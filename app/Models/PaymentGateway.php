<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'provider', 'credentials', 'mode', 'status'
    ];

    protected $casts = [
        'credentials' => 'array',
        'status' => 'boolean',
    ];
}
