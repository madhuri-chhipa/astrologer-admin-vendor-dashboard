<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'sku',
        'slug',
        'tags',
        'is_featured',
        'is_trending',
        'meta_tags',
        'meta_keywords',
        'meta_description',
        'original_price',
        'sale_price',
        'quantity',
        'short_description',
        'description',
        'media',
        'product_image',
        'attributes',
        'gst_slab',
        'status',
    ];

    protected $casts = [
        'images' => 'array',        // JSON array of image URLs
        'status' => 'boolean',
    ];

    // Relationship: Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }
}
