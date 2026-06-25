<?php

namespace App\Models;
use App\Models\KuesionerDetail;
use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
    protected $fillable = ['nis', 'tahun_periode', 'status_alumni', 'is_selesai'];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'nis', 'nis');
    }

    public function detail()
    {
        return $this->hasOne(KuesionerDetail::class, 'kuesioner_id');
    }
}