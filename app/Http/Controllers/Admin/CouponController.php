<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    // List all coupons
    public function index()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->paginate(20);
        return view('coupons.list', compact('coupons'));
    }

    // Show create form
    public function create()
    {
        return view('coupons.create');
    }

    // Store new coupon
    public function store(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|unique:coupons,coupon_code',
            'discount_type' => 'required|in:Flat,Percent,Free Shipping',
            'discount_value' => 'required_if:discount_type,Flat,Percent|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        Coupon::create($request->all());

        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function validateCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'products' => 'nullable|array',
        ]);

        $coupon = Coupon::where('coupon_code', $request->coupon_code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
        }

        // 🔹 Basic status check
        if ($coupon->status !== 'Active') {
            return response()->json(['success' => false, 'message' => 'Coupon is inactive.']);
        }

        // 🔹 Date validity
        $today = now();
        if ($coupon->start_date && $today->lt($coupon->start_date)) {
            return response()->json(['success' => false, 'message' => 'Coupon not active yet.']);
        }
        if ($coupon->end_date && $today->gt($coupon->end_date)) {
            return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
        }

        // 🔹 Usage limits
        if ($coupon->usage_limit && $coupon->total_used >= $coupon->usage_limit) {
            return response()->json(['success' => false, 'message' => 'Coupon usage limit reached.']);
        }

        // (optional) if you track usage per user, check usage_limit_per_user here

        // --- ✅ PRODUCT & CATEGORY VALIDATION ---
        $selectedProducts = collect($request->products);
        $selectedProductIds = $selectedProducts->pluck('id')->map(fn($id) => (int) $id)->toArray();

        // Example: fetch product categories from DB
        $selectedCategoryIds = \App\Models\Product::whereIn('id', $selectedProductIds)
            ->pluck('category_id')->unique()->toArray();

        // Restrict products
        if (!empty($coupon->restrict_products)) {
            $allowedProducts = collect($coupon->restrict_products)->map(fn($id) => (int)$id);
            $valid = collect($selectedProductIds)->intersect($allowedProducts);
            if ($valid->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Coupon not valid for selected products.']);
            }
        }

        // Exclude products
        if (!empty($coupon->exclude_products)) {
            $excludedProducts = collect($coupon->exclude_products)->map(fn($id) => (int)$id);
            $conflict = collect($selectedProductIds)->intersect($excludedProducts);
            if ($conflict->isNotEmpty()) {
                return response()->json(['success' => false, 'message' => 'Some products are excluded from this coupon.']);
            }
        }

        // Restrict categories
        if (!empty($coupon->restrict_categories)) {
            $allowedCategories = collect($coupon->restrict_categories)->map(fn($id) => (int)$id);
            $validCat = collect($selectedCategoryIds)->intersect($allowedCategories);
            if ($validCat->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Coupon not valid for selected categories.']);
            }
        }

        // Exclude categories
        if (!empty($coupon->exclude_categories)) {
            $excludedCategories = collect($coupon->exclude_categories)->map(fn($id) => (int)$id);
            $conflictCat = collect($selectedCategoryIds)->intersect($excludedCategories);
            if ($conflictCat->isNotEmpty()) {
                return response()->json(['success' => false, 'message' => 'Some categories are excluded from this coupon.']);
            }
        }

        // --- ✅ Spend validation ---
        if ($coupon->min_spend && $request->total_amount < $coupon->min_spend) {
            return response()->json(['success' => false, 'message' => "Minimum spend ₹{$coupon->min_spend} required."]);
        }
        if ($coupon->max_spend && $request->total_amount > $coupon->max_spend) {
            return response()->json(['success' => false, 'message' => "Maximum spend ₹{$coupon->max_spend} exceeded."]);
        }

        // --- ✅ Discount Calculation ---
        $discount = 0;
        if ($coupon->discount_type === 'Flat') {
            $discount = $coupon->discount_value;
        } elseif ($coupon->discount_type === 'Percent') {
            $discount = $request->total_amount * ($coupon->discount_value / 100);
        } elseif($coupon->discount_type === 'Free Shipping') {
            $discount = $request->total_amount; 
        }

        // Cap discount at total amount
        $discount = min($discount, $request->total_amount);
        $finalTotal = $request->total_amount - $discount;

        // --- (optional) Increment usage count here ---
        // $coupon->increment('total_used');

        return response()->json([
            'success' => true,
            'message' => "Coupon applied successfully! You saved ₹" . number_format($discount, 2),
            'discount' => round($discount, 2),
            'final_total' => round($finalTotal, 2),
        ]);
    }

    // Show edit form
    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('coupons.edit', compact('coupon'));
    }

    // Update coupon
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'coupon_code' => 'required|unique:coupons,coupon_code,' . $id,
            'discount_type' => 'required|in:Flat,Percent,Free Shipping',
            'discount_value' => 'required_if:discount_type,Flat,Percent|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $coupon->update($request->all());

        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully.');
    }

    // Delete coupon
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('coupons.index')->with('success', 'Coupon deleted successfully.');
    }
}
