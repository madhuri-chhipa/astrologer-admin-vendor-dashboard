<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // --- SEARCH ---
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('sku', 'like', "%$search%")
                    ->orWhere('tags', 'like', "%$search%")
                    ->orWhere('meta_keywords', 'like', "%$search%");
            });
        }

        // --- CATEGORY FILTER ---
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('subcategory_id')) {
            $query->where('subcategory_id', $request->subcategory_id);
        }

        // --- PRICE FILTER ---
        if ($request->filled('min_price')) {
            $query->where('sale_price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('sale_price', '<=', $request->max_price);
        }

        // --- FEATURED / TRENDING ---
        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->is_featured);
        }

        if ($request->filled('is_trending')) {
            $query->where('is_trending', $request->is_trending);
        }

        // --- SORTING ---
        if ($request->filled('sort_by')) {
            switch ($request->sort_by) {
                case 'price_asc':
                    $query->orderBy('sale_price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('sale_price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'trending':
                    $query->orderBy('is_trending', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // --- PAGINATION ---
        $perPage = $request->filled('per_page') ? intval($request->per_page) : 10;
        $products = $query->paginate($perPage);

        // --- TRANSFORM MEDIA JSON ---
        $products->getCollection()->transform(function ($product) {
            $product->media = $product->media ? json_decode($product->media) : [];
            return $product;
        });

        return response()->json($products);
    }

    public function getSingleProduct(Request $request)
    {
        // ✅ Validate input
        $request->validate([
            'product_id' => 'required|exists:products,slug',
        ]);

        // ✅ Fetch product by slug (not using find)
        $product = Product::where('slug', $request->product_id)->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
            ], 404);
        }

        // ✅ Decode media JSON safely
        $product->media = $product->media ? json_decode($product->media, true) : [];

        return response()->json([
            'status' => true,
            'data' => $product,
        ]);
    }
}
