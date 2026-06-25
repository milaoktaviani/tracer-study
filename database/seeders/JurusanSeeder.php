<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel dulu biar ID-nya mulai dari 1 lagi dan nggak bentrok
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('jurusans')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $jurusans = [
            ['nama_jurusan' => 'Teknik dan Bisnis Sepeda Motor', 'created_at' => now(), 'updated_at' => now()], // ID 1
            ['nama_jurusan' => 'Teknik Komputer dan Jaringan', 'created_at' => now(), 'updated_at' => now()], // ID 2
            ['nama_jurusan' => 'Perbankan Syariah', 'created_at' => now(), 'updated_at' => now()],           // ID 3
            ['nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran', 'created_at' => now(), 'updated_at' => now()], // ID 4
        ];

        DB::table('jurusans')->insert($jurusans);
    }
}