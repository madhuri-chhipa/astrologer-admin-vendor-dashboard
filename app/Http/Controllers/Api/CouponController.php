<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function validateCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'amount' => 'required|numeric|min:0',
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
        if ($coupon->min_spend && $request->amount < $coupon->min_spend) {
            return response()->json(['success' => false, 'message' => "Minimum spend ₹{$coupon->min_spend} required."]);
        }
        if ($coupon->max_spend && $request->amount > $coupon->max_spend) {
            return response()->json(['success' => false, 'message' => "Maximum spend ₹{$coupon->max_spend} exceeded."]);
        }

        // --- ✅ Discount Calculation ---
        $discount = 0;
        if ($coupon->discount_type === 'Flat') {
            $discount = $coupon->discount_value;
        } elseif ($coupon->discount_type === 'Percent') {
            $discount = $request->amount * ($coupon->discount_value / 100);
        } elseif($coupon->discount_type === 'Free Shipping') {
            $discount = $request->amount; 
        }

        // Cap discount at total amount
        $discount = min($discount, $request->amount);
        $finalTotal = $request->amount - $discount;

        // --- (optional) Increment usage count here ---
        // $coupon->increment('total_used');

        return response()->json([
            'success' => true,
            'message' => "Coupon applied successfully! You saved ₹" . number_format($discount, 2),
            'discount' => round($discount, 2),
            'final_total' => round($finalTotal, 2),
        ]);
    }
}
