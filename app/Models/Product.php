<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'sku',
        'slug',
        'original_price',
        'sale_price',
        'quantity',
        'short_description',
        'description',
        'images',
        'attributes',
        'gst_slab',
        'status',
    ];

    protected $casts = [
        'images' => 'array',        // JSON array of image URLs
        'attributes' => 'array',    // JSON key/value pairs for product attributes
        'status' => 'boolean',
    ];

    // Relationship: Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Optional helper: get subcategory name if stored as JSON/array
    public function getSubcategoryNameAttribute()
    {
        // if subcategory_id is numeric, it can be a reference; else return value
        return $this->subcategory_id ?? null;
    }
}
