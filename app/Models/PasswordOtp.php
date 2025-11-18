<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordOtp extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_hp',
        'otp_code',
        'expired_at'
    ];

    protected $dates = ['expired_at'];
}
