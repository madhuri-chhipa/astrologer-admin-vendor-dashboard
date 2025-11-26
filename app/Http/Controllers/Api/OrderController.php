<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'           => 'required|numeric|min:0',
            'total_amount'     => 'required|numeric|min:0',
            'billing_name'     => 'required|string|max:255',
            'billing_phone'    => 'required|string|max:20',
            'billing_street'   => 'required|string|max:255',
            'billing_city'     => 'required|string|max:100',
            'billing_pincode'  => 'required|string|max:20',
            'billing_state'    => 'required|string|max:100',
            'billing_country'  => 'required|string|max:100',
            'shipping_name'    => 'nullable|string|max:255',
            'shipping_phone'   => 'nullable|string|max:20',
            'shipping_street'  => 'nullable|string|max:255',
            'shipping_city'    => 'nullable|string|max:100',
            'shipping_pincode' => 'nullable|string|max:20',
            'shipping_state'   => 'nullable|string|max:100',
            'shipping_country' => 'nullable|string|max:100',
            'payment_method'   => 'required',
            'shipping_method'  => 'required|string|max:100',
            'shipping_charge'  => 'nullable|numeric|min:0',
            'order_notes'      => 'nullable|string|max:1000',
            'products'         => 'required',
            'discount'         => 'nullable|numeric|min:0',
        ]);
        $products = json_decode($validated['products'], true);
        if (!is_array($products) || empty($products)) {
            return response()->json(['error' => 'Invalid product data'], 422);
        }
        $user = $request->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated['user_id'] = $user->id;
        $validated['status'] = 'Pending';
        $validated['payment_status'] = $validated['payment_method'] === 'COD' ? 'COD' : 'Unpaid';
        $validated['order_id'] = 'ORD-' . strtoupper(uniqid());
        $validated['order_date'] = now();
        DB::beginTransaction();
        try {
            $order = Order::create($validated);

            foreach ($products as $p) {
                $product = Product::find($p['id']);
                if ($product && $product->quantity >= $p['quantity']) {
                    $product->decrement('quantity', $p['quantity']);
                } else {
                    throw new \Exception("Insufficient stock for product ID {$p['id']}");
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_id' => $order->order_id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
