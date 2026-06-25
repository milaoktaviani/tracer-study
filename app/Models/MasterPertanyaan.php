<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPertanyaan extends Model
{
    use HasFactory;

    // Kasih tahu Laravel kalau tabelnya namanya master_pertanyaans
    protected $table = 'master_pertanyaans';

    // Kolom yang boleh diisi
    protected $fillable = ['teks_pertanyaan', 'kategori', 'kode_pertanyaan', 'tipe_input'];

    // Relasi ke tabel pilihan_jawabans
    public function pilihanJawaban()
    {
        return $this->hasMany(PilihanJawaban::class, 'master_pertanyaan_id');
    }
}