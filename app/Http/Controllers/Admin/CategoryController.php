<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.list', compact('categories'));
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
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('category_image')) {
            // Delete old image if exists
            if ($request->category_image) {
                $oldPath = public_path(parse_url($request->category_image, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload new image to public/astrologrs/
            $file = $request->file('category_image');
            $filename = uniqid('category_') . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('categories');
            $file->move($destinationPath, $filename);
            $category_image = asset('categories/' . $filename);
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
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $category = Category::findOrFail($id);

        if ($request->hasFile('category_image')) {
            if ($category->category_image) {
                $oldPath = public_path(parse_url($category->category_image, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('category_image');
            $filename = uniqid('category_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('categories'), $filename);
            $category_image = asset('categories/' . $filename);
        } else {
            $category_image = $category->category_image;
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

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
