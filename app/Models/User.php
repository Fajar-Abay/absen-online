<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    // Tambahkan kolom phone dan reset_code ke fillable
    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->absen_code) {
                $user->absen_code = strtoupper(Str::random(6)); // Contoh: 6 karakter acak
            }
        });
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, "kelas_id");
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, "jurusan_id");
    }
}
