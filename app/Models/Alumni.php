<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';

    protected $fillable = [
        'user_id',
        'nis',
        'nama',          // Pastikan ini ada kalau di migration ada kolom nama
        'tgl_lahir',
        'jurusan_id',    // GANTI dari 'jurusan' jadi 'jurusan_id'
        'tahun_lulus',
        'no_hp',
        'email_alumni',
        'alamat',
        'status_alumni',
        'hasil_cluster'
    ];

    // Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // TAMBAHKAN INI: Relasi ke tabel Jurusan
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
}