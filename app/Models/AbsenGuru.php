<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsenGuru extends Model
{
    use HasFactory;

    protected $table = 'absen_gurus'; // nama tabel di database

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
    ];
}
