<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;
    protected $dates = ['deleted_at'];

    protected $table = 'coupons';

    protected $fillable = [
        'coupon_code',
        'description',
        'discount_type',
        'discount_value',
        'min_spend',
        'max_spend',
        'start_date',
        'end_date',
        'usage_limit',
        'usage_limit_per_user',
        'restrict_products',
        'exclude_products',
        'restrict_categories',
        'exclude_categories',
        'total_used',
        'status',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_spend' => 'decimal:2',
        'max_spend' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
