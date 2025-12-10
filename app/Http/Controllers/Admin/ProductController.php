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
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $images = [];
        if ($request->has('images_order') && !empty($request->images_order)) {
            $images = json_decode($request->images_order, true);
        }
        $product_image = $request->product_image;

        // Handle new product image upload
        if ($request->hasFile('product_image')) {
            // Delete old image if exists
            if ($request->product_image) {
                $oldPath = public_path(parse_url($request->product_image, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload new image to public/products/
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('products');
            $file->move($destinationPath, $filename);
            $product_image = asset('products/' . $filename);
        }
        $mediaUrls = [];
        foreach ($images as $img) {
            if (Str::startsWith($img, ['http://', 'https://'])) {
                $mediaUrls[] = $img;
            } else {
                $mediaUrls[] = asset('products/' . $img);
            }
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
            'media' => !empty($mediaUrls) ? json_encode($mediaUrls) : null,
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

    // public function upload(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:10240', // max 10MB
    //     ]);

    //     $file = $request->file('file');
    //     $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
    //     $path = $file->storeAs('products', $filename, 'public');

    //     return response()->json([
    //         'success' => true,
    //         'path' => asset('public/assets/' . $path)
    //     ]);
    // }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::whereNull('parent_category_id')
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();

        $subcategories = Category::whereNotNull('parent_category_id')
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get()
            ->groupBy('parent_category_id');

        // Prepare media URLs for Dropzone
        $mediaUrls = [];
        if ($product->media) {
            $existing = explode(',', $product->media); // explode comma-separated string
            foreach ($existing as $img) {
                $path = $img;
                if (!str_contains($path, 'products/')) {
                    $path = 'products/' . ltrim($img, '/');
                }
                $mediaUrls[] = asset($path);
            }
        }

        // Pass array of URLs to Blade
        $product->media = $mediaUrls;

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
            'images_order' => 'nullable|string', // comma-separated filenames from hidden input
            'gst_slab' => 'required|in:5,12,18,28',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);

        // Handle product_image upload
        if ($request->hasFile('product_image')) {
            if ($product->product_image) {
                $oldPath = public_path(parse_url($product->product_image, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('products'), $filename);
            $product_image = asset('products/' . $filename);
        } else {
            $product_image = $product->product_image;
        }

        // --- Handle media files (images/videos) ---
        $mediaPaths = [];
        if ($request->images_order) {
            $images = explode(',', $request->images_order);

            foreach ($images as $img) {
                $img = trim($img);

                // If this is a URL, extract just the filename
                if (filter_var($img, FILTER_VALIDATE_URL)) {
                    $img = basename(parse_url($img, PHP_URL_PATH));
                }

                // Build the full URL for frontend
                $mediaPaths[] = asset('products/' . $img); // adjust folder if needed
            }
        }

        // Save as comma-separated string for DB
        $mediaString = !empty($mediaPaths) ? implode(',', $mediaPaths) : null;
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
            'media' => $mediaString,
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
