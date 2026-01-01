<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'category_name',    
        'parent_category_id',
        'category_slug',
        'meta_tag',
        'meta_keywords',
        'meta_description',
        'category_description',
        'category_image',
        'display_order',
        'is_active'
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

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_category_id');
    }
}
