<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('category_name')
        ->get(['id','category_name']);
        return view('products.list', compact('categories'));
    }
    
    public function getProductsData(Request $request)
    {
         $query = Product::query()
            ->with(['category:id,category_name'])
            ->select([
                'id',
                'category_id',
                'name',
                'sku',
                'sale_price',
                'original_price',
                'quantity',
                'product_image',
                'is_featured',
                'is_trending',
                'status',
                'created_at'
            ])
            ->when($request->name, fn ($q, $v) =>
                $q->where('name', 'like', "%{$v}%")
            )
            ->when($request->sku, fn ($q, $v) =>
                $q->where('sku', 'like', "%{$v}%")
            )
            ->when($request->status !== null && $request->status !== '', fn ($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->category_id, fn ($q, $v) =>
                $q->where('category_id', $v)
            )

            ->when($request->is_featured !== null && $request->is_featured !== '', fn ($q) =>
                $q->where('is_featured', $request->is_featured)
            )

            ->when($request->is_trending !== null && $request->is_trending !== '', fn ($q) =>
                $q->where('is_trending', $request->is_trending)
            )
            ->when($request->from_date || $request->to_date, function ($q) use ($request) {
                if ($request->from_date && $request->to_date) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($request->from_date)->startOfDay(),
                        Carbon::parse($request->to_date)->endOfDay()
                    ]);
                }
                elseif ($request->from_date) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                elseif ($request->to_date) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            });

        return DataTables::of($query)
            ->addIndexColumn()

            ->editColumn('product_image', function ($p) {
                $img = $p->product_image
                    ? asset($p->product_image)
                    : asset('assets/img/no-image.png');

                return '
                    <a href="'.$img.'" target="_blank">
                        <img src="'.$img.'" style="width:45px;height:45px;border-radius:6px;object-fit:cover">
                    </a>
                ';
            })

            ->addColumn('category', fn ($p) =>
                $p->category->category_name ?? '-'
            )

            ->addColumn('price', fn ($p) =>
                '₹'.$p->sale_price.' <br><small class="text-muted"><del>₹'.$p->original_price.'</del></small>'
            )

            ->editColumn('is_featured', fn ($p) =>
                $p->is_featured ? '<span class="badge bg-success">Yes</span>' : '-'
            )

            ->editColumn('is_trending', fn ($p) =>
                $p->is_trending ? '<span class="badge bg-info">Yes</span>' : '-'
            )

            ->addColumn('status', function ($c) {
                return '
                    <input type="checkbox"
                        class="status-toggle"
                        data-id="'.$c->id.'"
                        data-toggle="toggle" 
                        data-on="Active" 
                        data-off="Inactive" 
                        data-onstyle="primary" 
                        data-offstyle="secondary"
                        '.($c->status ? 'checked' : '').'>
                ';
            })

            ->editColumn('created_at', fn ($p) =>
                $p->created_at->format('d M Y')
            )

            ->addColumn('actions', fn ($p) =>
                '<a href="'.route('products.edit',$p->id).'" class="text-secondary">
                    <i class="fa fa-edit"></i>
                </a>
                <a href="javascript:void(0)" 
                    class="text-danger delete-category"
                    data-id="'.$p->id.'">
                        <i class="fa fa-trash"></i>
                </a>'
            )

            ->rawColumns([
                'product_image','price','status',
                'is_featured','is_trending','actions'
            ])
            ->toJson();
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
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();

            $path = 'products';
            $file->move(public_path($path), $filename);

            // ✅ Store RELATIVE path only
            $product_image = $path . '/' . $filename;
        }

        $mediaUrls = [];
        foreach ($images as $img) {
            // If already a relative path like products/xyz.jpg
            if (Str::startsWith($img, 'products/')) {
                $mediaUrls[] = $img;
            }
            // If only filename like xyz.jpg
            else {
                $mediaUrls[] = 'products/' . $img;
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

        return redirect()->route('products.list')->with('success', 'Product created successfully.');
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
            // ✅ Delete old photo
            if (!empty($product->product_image)) {
                $oldPath = public_path($product->product_image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            // ✅ Upload new photo
            $file = $request->file('product_image');
            $filename = uniqid('product_') . '.' . $file->getClientOriginalExtension();
            $path = 'products';
            $file->move(public_path($path), $filename);
            // ✅ Store RELATIVE path only
            $product_image = $path . '/' . $filename;
        } else{
            $product_image = $product->product_image;
        }

        // --- Handle media files (images/videos) ---
        $mediaPaths = [];
        if ($request->images_order) {
            $images = explode(',', $request->images_order);

            foreach ($images as $img) {
                $img = trim($img);

                // If frontend sent full URL, extract filename
                if (filter_var($img, FILTER_VALIDATE_URL)) {
                    $img = basename(parse_url($img, PHP_URL_PATH));
                }

                // Store ONLY relative path
                if (!Str::startsWith($img, 'products/')) {
                    $img = 'products/' . $img;
                }

                $mediaPaths[] = $img;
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

        return redirect()->route('products.list')->with('success', 'Product updated successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->status = $request->status;
        $product->save();
        return response()->json([
            'success' => true,
            'status'  => $product->status
        ]);
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}
