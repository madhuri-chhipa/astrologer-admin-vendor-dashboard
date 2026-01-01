<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;
    protected $dates = ['deleted_at'];

    protected $table = 'orders';

    protected $fillable = [
        'order_id',
        'user_id',
        'products',
        'quantities',
        'status',
        'payment_status',
        'amount',
        'discount',
        'total_amount',
        'order_date',
        'billing_address',
        'billing_name',
        'billing_phone',
        'billing_street',
        'billing_city',
        'billing_pincode',
        'billing_state',
        'billing_country',
        'shipping_address',
        'shipping_name',
        'shipping_phone',
        'shipping_street',
        'shipping_city',
        'shipping_pincode',
        'shipping_state',
        'shipping_country',
        'payment_method',
        'shipping_method',
        'shipping_charge',
        'tracking_number',
        'order_notes',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(Order::class);
    }
}
