<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Alumni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 4 Jurusan (Pastikan ID sesuai)
        DB::table('jurusans')->insert([
            ['id' => 1, 'nama_jurusan' => 'Teknik dan Bisnis Sepeda Motor', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_jurusan' => 'Teknik Komputer dan Jaringan', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_jurusan' => 'Perbankan Syariah', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Buat Admin
        User::create([
            'name' => 'Admin Tracer',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 3. Buat Akun Mila (TKJ)
        $mila = User::create([
            'name' => 'Mila Oktapiani',
            'username' => '123456',
            'password' => Hash::make('20031019'),
            'role' => 'alumni',
        ]);

        // 4. Buat Data Alumni Mila
        DB::table('alumnis')->insert([
            'user_id' => $mila->id,
            'nis' => '123456',
            'nama' => 'Mila Oktapiani',
            'tgl_lahir' => '2003-10-19',
            'jurusan_id' => 2, // TKJ
            'tahun_lulus' => 2022,
            'no_hp' => '08123456789',
            'alamat' => 'Bandung',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Buat Akun Budi (TKJ)
        $budi = User::create([
            'name' => 'Budi Santoso',
            'username' => '654321',
            'password' => Hash::make('20031212'),
            'role' => 'alumni',
        ]);

        // 6. Buat Data Alumni Budi
        DB::table('alumnis')->insert([
            'user_id' => $budi->id,
            'nis' => '654321',
            'nama' => 'Budi Santoso',
            'tgl_lahir' => '2003-12-12',
            'jurusan_id' => 2, // TKJ
            'tahun_lulus' => 2022,
            'no_hp' => '08776655443',
            'alamat' => 'Jakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Akun Citra Lestari (TKJ)
        $citra = User::create([
            'name' => 'Citra Lestari',
            'username' => '112233',
            'password' => Hash::make('20040512'),
            'role' => 'alumni',
        ]);

        DB::table('alumnis')->insert([
            'user_id' => $citra->id,
            'nis' => '112233',
            'nama' => 'Citra Lestari',
            'tgl_lahir' => '2004-05-12',
            'jurusan_id' => 2, // TKJ
            'tahun_lulus' => 2022,
            'no_hp' => '08554433221',
            'alamat' => 'Surabaya',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 8. Akun Dedi Wijaya (TKJ)
        $dedi = User::create([
            'name' => 'Dedi Wijaya',
            'username' => '445566',
            'password' => Hash::make('20031125'),
            'role' => 'alumni',
        ]);

        DB::table('alumnis')->insert([
            'user_id' => $dedi->id,
            'nis' => '445566',
            'nama' => 'Dedi Wijaya',
            'tgl_lahir' => '2003-11-25',
            'jurusan_id' => 2, // TKJ
            'tahun_lulus' => 2022,
            'no_hp' => '08998877665',
            'alamat' => 'Yogyakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // =======================================================================
        // TAMBAHAN DATA DUMMY BARU (BEDA JURUSAN)
        // =======================================================================

        // 9. Akun Fitri Handayani (Skenario: Jurusan Perbankan Syariah)
        $fitri = User::create([
            'name' => 'Fitri Handayani',
            'username' => '778899',
            'password' => Hash::make('20030814'), // Password: YYYYMMDD (14 Agustus 2003)
            'role' => 'alumni',
        ]);

        DB::table('alumnis')->insert([
            'user_id' => $fitri->id,
            'nis' => '778899',
            'nama' => 'Fitri Handayani',
            'tgl_lahir' => '2003-08-14',
            'jurusan_id' => 3, // Perbankan Syariah
            'tahun_lulus' => 2022,
            'no_hp' => '08112233445',
            'alamat' => 'Solo',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 10. Akun Gading Marten (Skenario: Jurusan Otomatisasi & Tata Kelola Perkantoran)
        $gading = User::create([
            'name' => 'Gading Marten',
            'username' => '998877',
            'password' => Hash::make('20040220'), // Password: YYYYMMDD (20 Februari 2004)
            'role' => 'alumni',
        ]);

        DB::table('alumnis')->insert([
            'user_id' => $gading->id,
            'nis' => '998877',
            'nama' => 'Gading Marten',
            'tgl_lahir' => '2004-02-20',
            'jurusan_id' => 4, // Otomatisasi & Tata Kelola Perkantoran
            'tahun_lulus' => 2022,
            'no_hp' => '08223344556',
            'alamat' => 'Semarang',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}