<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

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
            'subcategory_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'attributes' => 'nullable'
        ]);

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'slug' => Str::slug($request->name),
            'original_price' => $request->original_price,
            'sale_price' => $request->sale_price,
            'quantity' => $request->quantity ?? 0,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id ?? null,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'images' => $request->images ? json_encode($request->images) : null,
            // 'attributes' => $request->attributes ? json_encode($request->attributes) : null,
            'status' => 1
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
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
            'images' => 'nullable|array',
            'attributes' => 'nullable'
        ]);

        $product = Product::findOrFail($id);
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
            'images' => $request->images ? json_encode($request->images) : null,
            // 'attributes' => $request->attributes ? json_encode($request->attributes) : null,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
