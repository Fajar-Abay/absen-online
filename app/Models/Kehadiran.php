<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_siswa',
        'nisn',
        'kelas',
        'jurusan',
        'keterangan',
        'tanggal',
    ];
}
