<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    /**
     * Helper to build the base query for current cart (user or session)
     */
    protected function cartQuery(Request $request)
    {
        $userId = $request->user() ? $request->user()->id : null;
        $sessionId = $request->header('X-Session-ID');

        $query = CartItem::with('product');

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            if (!$sessionId) {
                // If no session id present, create one and return empty set
                return $query->whereRaw('1 = 0'); // empty
            }
            $query->where('session_id', $sessionId);
        }

        return $query;
    }

    /**
     * GET /api/cart
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->header('X-Session-ID');

        $itemsQuery = CartItem::with('product');

        if ($user) $itemsQuery->where('user_id', $user->id);
        else $itemsQuery->where('session_id', $sessionId);

        $items = $itemsQuery->get();

        // Recalculate totals from product current price (optional) or trust stored price
        $subtotal = $items->sum('total');

        return response()->json([
            'items' => $items,
            'subtotal' => number_format($subtotal, 2, '.', ''),
        ]);
    }

    /**
     * POST /api/cart/add
     */
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','integer','exists:products,id'],
            'quantity' => ['required','integer','min:1'],
            'meta' => ['nullable','array'], // e.g. size/color
        ]);

        $product = Product::findOrFail($data['product_id']);

        // Optional: check stock
        if (isset($product->quantity) && $product->quantity < $data['quantity']) {
            return response()->json(['message' => 'Not enough stock'], 400);
        }

        $user = $request->user();
        $sessionId = $request->header('X-Session-ID');

        // Find existing item (match product + meta)
        $existing = CartItem::where('product_id', $product->id)
            ->where(function($q) use ($user, $sessionId) {
                if ($user) $q->where('user_id', $user->id);
                else $q->where('session_id', $sessionId);
            })
            ->get()
            ->filter(function($item) use ($request) {
                // If meta present, compare; otherwise treat as matching
                $meta = $request->input('meta', []);
                return $item->meta == $meta;
            })->first();

        $price = $product->sale_price; // take current product price
        $quantity = $data['quantity'];
        $total = round($price * $quantity, 2);

        if ($existing) {
            $existing->quantity = $existing->quantity + $quantity;
            $existing->price = $price; // optionally update price to current
            $existing->total = round($existing->quantity * $existing->price, 2);
            $existing->save();
            $cartItem = $existing;
        } else {
            $cartItem = CartItem::create([
                'user_id' => $user ? $user->id : null,
                'session_id' => $user ? null : $sessionId,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $total,
                'meta' => $request->input('meta', null),
            ]);
        }

        return response()->json(['message' => 'Added to cart', 'item' => $cartItem], 201);
    }

    /**
     * PUT /api/cart/update/{id}
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => ['required','integer','min:1'],
        ]);

        $user = $request->user();
        $sessionId = $request->header('X-Session-ID');

        $cartItem = CartItem::findOrFail($id);

        // check ownership
        if ($user) {
            if ($cartItem->user_id !== $user->id) return response()->json(['message'=>'Forbidden'], 403);
        } else {
            if ($cartItem->session_id !== $sessionId) return response()->json(['message'=>'Forbidden'], 403);
        }

        // Optional: check product stock
        if (isset($cartItem->product->quantity) && $cartItem->product->quantity < $data['quantity']) {
            return response()->json(['message' => 'Not enough stock'], 400);
        }

        $cartItem->quantity = $data['quantity'];
        // decide whether to refresh price or keep existing price; here we keep existing price
        $cartItem->total = round($cartItem->product->sale_price * $cartItem->quantity, 2);
        $cartItem->save();

        return response()->json(['message' => 'Cart updated', 'item' => $cartItem]);
    }

    /**
     * DELETE /api/cart/remove/{id}
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $sessionId = $request->header('X-Session-ID');

        $cartItem = CartItem::findOrFail($id);

        if ($user) {
            if ($cartItem->user_id !== $user->id) return response()->json(['message'=>'Forbidden'], 403);
        } else {
            if ($cartItem->session_id !== $sessionId) return response()->json(['message'=>'Forbidden'], 403);
        }

        $cartItem->delete();
        return response()->json(['message' => 'Item removed']);
    }

    /**
     * POST /api/cart/clear   (optional)
     */
    public function clear(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->header('X-Session-ID');

        $query = CartItem::query();
        if ($user) $query->where('user_id', $user->id);
        else $query->where('session_id', $sessionId);

        $deleted = $query->delete();

        return response()->json(['message' => 'Cart cleared']);
    }

    /**
     * POST /api/cart/merge
     * Called after user login: includes session_id body — merges guest cart into authenticated user's cart.
     * Request body: { "session_id": "uuid-from-frontend" }
     */
    public function merge(Request $request)
    {
        $data = $request->validate([
            'session_id' => ['required','string'],
        ]);

        $user = $request->user();
        if (!$user) return response()->json(['message' => 'Unauthenticated'], 401);

        $sessionId = $data['session_id'];

        $guestItems = CartItem::where('session_id', $sessionId)->get();

        foreach ($guestItems as $gItem) {
            // Try to find matching existing item for this user (match product + meta)
            $existing = CartItem::where('product_id', $gItem->product_id)
                ->where('user_id', $user->id)
                ->get()
                ->filter(function($item) use ($gItem) {
                    return $item->meta == $gItem->meta;
                })->first();

            if ($existing) {
                $existing->quantity += $gItem->quantity;
                $existing->total = round($existing->quantity * $existing->price, 2);
                $existing->save();
                $gItem->delete();
            } else {
                $gItem->user_id = $user->id;
                $gItem->session_id = null;
                $gItem->save();
            }
        }

        return response()->json(['message' => 'Cart merged']);
    }
}
