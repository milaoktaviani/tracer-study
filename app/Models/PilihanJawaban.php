<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PilihanJawaban extends Model
{
    use HasFactory;

    protected $table = 'pilihan_jawabans';

    // 1. UBAH pertanyaan_id JADI master_pertanyaan_id
    protected $fillable = ['master_pertanyaan_id', 'teks_pilihan', 'bobot'];

    // 2. RELASI BALIK JUGA HARUS SAMA
    public function masterPertanyaan()
    {
        return $this->belongsTo(MasterPertanyaan::class, 'master_pertanyaan_id');
    }
}