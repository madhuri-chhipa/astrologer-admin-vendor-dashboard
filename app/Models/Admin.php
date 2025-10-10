<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins';

    protected $fillable = [
        'name', 'email', 'mobile_number', 'password_hash', 'notes',
        'login_otp',
        'login_otp_expires_at',
        'reset_otp',
        'reset_otp_expires_at',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // override to use password_hash instead of password
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
