<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.list', compact('products'));
    }
    public function create()
    {
        $categories = Category::whereNull('parent_category_id') // only top-level categories
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();

        // Get subcategories grouped by parent_category_id
        $subcategories = Category::whereNotNull('parent_category_id')
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get()
            ->groupBy('parent_category_id');

        return view('products.create', compact('categories', 'subcategories'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|unique:products,sku',
            'original_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(function ($query) use ($request) {
                    return $query->where('parent_category_id', $request->category_id);
                }),
            ],
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images_order' => 'nullable|string', // JSON array from hidden field
            'gst_slab' => 'required|in:5,12,18,28',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Decode uploaded images order JSON
        $images = [];
        if ($request->has('images_order') && !empty($request->images_order)) {
            $images = json_decode($request->images_order, true);
        }

        if($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename, 'public');
            $product_image = asset('storage/' . $path);
        }

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'slug' => Str::slug($request->name),
            'original_price' => $request->original_price,
            'sale_price' => $request->sale_price,
            'quantity' => $request->quantity ?? 0,
            'category_id' => $request->category_id ?? 1,
            'subcategory_id' => $request->filled('subcategory_id') ? $request->subcategory_id : null,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'media' => !empty($images) ? json_encode($images) : null,
            'tags' => $request->tags,
            'meta_tags' => $request->meta_tags,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
            'is_featured' => $request->is_featured,
            'is_trending' => $request->is_trending,
            'gst_slab' => $request->gst_slab,
            'product_image' => $product_image,
            'status' => 1,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('products', $filename, 'public');

        return response()->json([
            'success' => true,
            'path' => asset('storage/' . $path)
        ]);
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::whereNull('parent_category_id') // only top-level categories
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();

        // Get subcategories grouped by parent_category_id
        $subcategories = Category::whereNotNull('parent_category_id')
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get()
            ->groupBy('parent_category_id');
        return view('products.edit', compact('product', 'categories', 'subcategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|unique:products,sku,' . $id,
            'original_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images_order' => 'nullable|string', // JSON array from hidden input
            'gst_slab' => 'required|in:5,12,18,28',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $images = [];
        if ($request->has('images_order') && !empty($request->images_order)) {
            $images = json_decode($request->images_order, true);
        }
        if($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('products', $filename, 'public');
            $product_image = asset('storage/' . $path);
        }
        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'slug' => Str::slug($request->name),
            'original_price' => $request->original_price,
            'sale_price' => $request->sale_price,
            'quantity' => $request->quantity ?? 0,
            'category_id' => $request->category_id ?? 1,
            'subcategory_id' => $request->subcategory_id ?? null,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'media' => !empty($images) ? json_encode($images) : null,
            'tags' => $request->tags,
            'meta_tags' => $request->meta_tags,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
            'is_featured' => $request->is_featured,
            'is_trending' => $request->is_trending,
            'product_image' => $product_image,
            'gst_slab' => $request->gst_slab,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
