<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi'
    ];

    /**
     * Get the siswas for the Jurusan
     */
    public function siswas()
    {
        return $this->hasMany(User::class, 'jurusan_id');
    }

}
