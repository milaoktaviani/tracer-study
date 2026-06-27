<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuesionerDetail extends Model
{
    // Karena nama tabel lu pake jamak (details), kita tegasin di sini
    protected $table = 'kuesioner_details';

    protected $fillable = [
        'kuesioner_id',
        'masa_tunggu',
        'v_masa_tunggu',
        'nama_instansi_usaha',
        'jabatan_jenis_usaha',
        'kontak_pendapatan',
        'kesesuaian',
        'v_kesesuaian',
        'nama_univ_faktor',
        'prodi_jenjang',
        'v_status',
        'cluster',
    ];

    // Relasi balik ke Kuesioner (Induk)
    public function kuesioner()
    {
        return $this->belongsTo(Kuesioner::class, 'kuesioner_id');
    }
}