<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Fetch all active categories
        $categories = Category::where(['parent_category_id' => null, 'is_active' => 1])
            ->select('id', 'category_name', 'category_slug')
            ->orderBy('category_name')
            ->get();

        return response()->json($categories);
    }

    public function subcategories(Category $category)
    {
        $subcategories = $category->where(['parent_category_id' => $category->id, 'is_active' => 1])
            ->select('id', 'category_name', 'parent_category_id', 'category_slug')
            ->orderBy('category_name')
            ->get();

        return response()->json($subcategories);
    }
}
