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
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('category_image')) {
            $imagePath = $request->file('category_image')->store('categories', 'public');
        }
        Category::create([
            'category_name' => $request->category_name,
            'parent_category_id' => $request->parent_category_id ?? null,
            'category_slug' => Str::slug($request->category_name),
            'category_description' => $request->category_description,
            'category_image' => $imagePath,
            'display_order' => $request->display_order ?? 0,
            'is_active' => $request->is_active ?? 1,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::find($id);
        if(!$category) {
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
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $category = Category::findOrFail($id);

        $imagePath = $category->category_image;
        if ($request->hasFile('category_image')) {
            $imagePath = $request->file('category_image')->store('categories', 'public');
        }

        $category->update([
            'category_name' => $request->category_name,
            'parent_category_id' => $request->parent_category_id ?? null,
            'category_slug' => Str::slug($request->category_name),
            'category_description' => $request->category_description,
            'category_image' => $imagePath,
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
