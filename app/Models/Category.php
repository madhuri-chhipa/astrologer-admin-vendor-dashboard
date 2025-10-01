<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_name',
        'parent_category_id',
        'category_slug',
        'category_description',
        'category_image',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'subcategories' => 'array', // automatically cast JSON to array
        'status' => 'boolean',
    ];

    // Relationship: One category can have many products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
