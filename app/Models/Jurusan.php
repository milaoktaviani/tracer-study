<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusans';
    protected $fillable = ['nama_jurusan'];

    // Biar makin mantap, tambahin relasi ke Alumni (Kebalikan yang tadi)
    public function alumni()
    {
        return $this->hasMany(Alumni::class, 'jurusan_id');
    }
}