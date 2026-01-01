<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $parents = Category::whereNull('parent_category_id')
            ->orWhere('parent_category_id', 0)
            ->orderBy('category_name')
            ->get(['id','category_name']);
        return view('categories.list', compact('categories','parents'));
    }

    public function getCategoriesData(Request $request)
    {
        $query = Category::query()
            ->with('parent:id,category_name')
            ->when($request->name, fn ($q, $v) =>
                $q->where('category_name', 'like', "%{$v}%")
            )
            ->when($request->parent_id, fn ($q, $v) =>
                $q->where('parent_category_id', $v)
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
            })
            ->when($request->status !== null, fn ($q) =>
                $q->where('is_active', $request->status)
            );

        return DataTables::of($query)
            ->addIndexColumn()

            ->editColumn('category_image', function ($c) {
                $img = $c->category_image
                    ? asset($c->category_image)
                    : asset('assets/img/default-category.png');

                return '<img src="'.$img.'" style="width:40px;height:40px;border-radius:6px;object-fit:cover">';
            })
            ->editColumn('created_at', fn ($u) => $u->created_at->format('d/m/Y'))
            ->addColumn('parent_name', fn ($c) =>
                $c->parent ? $c->parent->category_name : '-'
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
                        '.($c->is_active ? 'checked' : '').'>
                ';
            })

            ->addColumn('actions', function ($c) {
                return '
                    <a href="'.route('categories.edit',$c->id).'">
                        <i class="fa fa-edit"></i>
                    </a>
                    <a href="javascript:void(0)" 
                        class="text-danger delete-category"
                        data-id="'.$c->id.'">
                            <i class="fa fa-trash"></i>
                    </a>
                ';
            })

            ->rawColumns(['category_image','status','actions'])
            ->toJson();
    }

    public function create()
    {
        $categories = Category::whereNull('parent_category_id') // only top-level categories
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return view('categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_category_id' => 'nullable|exists:categories,id',
            'category_description' => 'nullable|string',
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('category_image')) {
            $file = $request->file('category_image');
            $filename = uniqid('category_') . '.' . $file->getClientOriginalExtension();

            $path = 'category';
            $file->move(public_path($path), $filename);

            // ✅ Store RELATIVE path only
            $data['category_image'] = $path . '/' . $filename;
        }
        
        Category::create([
            'category_name' => $request->category_name,
            'parent_category_id' => $request->parent_category_id ?? null,
            'category_slug' => Str::slug($request->category_name),
            'category_description' => $request->category_description,
            'category_image' => $category_image ?? null,
            'display_order' => $request->display_order ?? 0,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('categories.index')->with('error', 'Category not found.');
        }
        $categories = Category::whereNull('parent_category_id') // only top-level categories
            ->where('is_active', 1)
            ->orderBy('display_order', 'asc')
            ->get();
        return view('categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_category_id' => 'nullable|exists:categories,id',
            'category_description' => 'nullable|string',
            'category_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $category = Category::findOrFail($id);

        // Handle profile photo upload
        if ($request->hasFile('category_image')) {
            // ✅ Delete old photo
            if (!empty($category->category_image)) {
                $oldPath = public_path($category->category_image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            // ✅ Upload new photo
            $file = $request->file('category_image');
            $filename = uniqid('category_') . '.' . $file->getClientOriginalExtension();
            $path = 'category';
            $file->move(public_path($path), $filename);
            // ✅ Store RELATIVE path only
            $category_image = $path . '/' . $filename;
        }
        $category->update([
            'category_name' => $request->category_name,
            'parent_category_id' => $request->parent_category_id ?? null,
            'category_slug' => Str::slug($request->category_name),
            'category_description' => $request->category_description,
            'category_image' => $category_image,
            'display_order' => $request->display_order ?? 0,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('categories.list')->with('success', 'Category updated successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->is_active = $request->is_active;
        if($category->is_active == '1'){
            $status = 'active';
        }else{
            $status = 'inactive';
        }
        $category->save();
        return response()->json([
            'success' => true,
            'status'  => $status
        ]);
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}
