<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kuesioner;
use App\Models\KuesionerDetail;
use Illuminate\Support\Facades\Auth;

class KuesionerController extends Controller
{
    public function index()
    {
        $alumni = Auth::user()->alumni;
        
        // Cek apakah alumni ini sudah pernah mengisi kuesioner sebelumnya
        $kuesioner = Kuesioner::where('nis', $alumni->nis)->first();

        return view('alumni.kuesioner', compact('alumni', 'kuesioner'));
    }

    public function store(Request $request)
    {
        $alumni = Auth::user()->alumni;

        // =======================================================================
        // PERBAIKAN: VALIDASI DINAMIS & KONDISIONAL
        // =======================================================================
        // 1. Aturan Validasi Utama (Status Alumni Wajib Dipilih)
        $rules = [
            'status_alumni' => 'required|in:Bekerja,Wirausaha,Studi,Belum Bekerja',
        ];

        // 2. Tambah Aturan Validasi Tambahan Tergantung Status yang Dipilih
        if ($request->status_alumni === 'Bekerja') {
            $rules['b_nama_perusahaan'] = 'required|string|max:255';
            $rules['b_jabatan']         = 'required|string|max:255';
            $rules['b_masa_tunggu']     = 'required|string';
            $rules['b_kesesuaian']      = 'required|string';
        } elseif ($request->status_alumni === 'Wirausaha') {
            $rules['w_nama_usaha']      = 'required|string|max:255';
            $rules['w_jenis_usaha']     = 'required|string|max:255';
            $rules['w_penghasilan']     = 'required|numeric|min:0';
            $rules['w_masa_tunggu']     = 'required|string';
            $rules['w_kesesuaian']      = 'required|string';
        } elseif ($request->status_alumni === 'Studi') {
            $rules['s_nama_univ']       = 'required|string|max:255';
            $rules['s_prodi']           = 'required|string|max:255';
            $rules['s_jenjang']         = 'required|string';
        } elseif ($request->status_alumni === 'Belum Bekerja') {
            $rules['bk_penghambat']     = 'required|string|min:5';
        }

        // 3. Custom Pesan Peringatan Berbahasa Indonesia
        $messages = [
            'status_alumni.required' => 'Pilih salah satu status Anda setelah lulus!',
            'required'               => 'Kolom ini wajib diisi lengkap, tidak boleh kosong!',
            'numeric'                => 'Inputan kolom ini harus berupa angka!',
            'min'                    => 'Keterangan terlalu pendek, harap isi lebih jelas!',
        ];

        // 4. Jalankan Proses Validasi Sistem
        $request->validate($rules, $messages);


        // =======================================================================
        // PROSES PENYIMPANAN DATA (Tetap Menggunakan Logika Bisnis K-Means Kamu)
        // =======================================================================
        
        // Simpan atau Update ke Tabel Utama (kuesioners)
        $kuesioner = Kuesioner::updateOrCreate(
            ['nis' => $alumni->nis],
            [
                'tahun_periode' => 2026,
                'status_alumni' => $request->status_alumni,
                'is_selesai' => true // Kunci status menjadi 'Sudah Mengisi'
            ]
        );

        // Set Nilai Default untuk Teks dan Angka Konversi K-Means
        $masa_tunggu = null;
        $v_masa_tunggu = 0; // Default jika belum/tidak bekerja
        
        $kesesuaian = null;
        $v_kesesuaian = 0; // Default jika tidak sesuai / belum kerja
        
        // Konversi Vektor Status ($X_3): Belum=0, Kerja=1, Wirausaha=2, Studi=3
        $v_status = 0; 

        $nama_instansi_usaha = null;
        $jabatan_jenis_usaha = null;
        $nama_univ_faktor = null;
        $prodi_jenjang = null;

        // Logika Percabangan Kondisional & Konversi Angka Matematika K-Means
        if ($request->status_alumni == 'Bekerja') {
            $v_status = 1;
            $masa_tunggu = $request->b_masa_tunggu;
            $nama_instansi_usaha = $request->b_nama_perusahaan;
            $jabatan_jenis_usaha = $request->b_jabatan;
            $kesesuaian = $request->b_kesesuaian;

            // Konversi Masa Tunggu Kerja ($X_1)
            if ($masa_tunggu == '<= 3 bulan') $v_masa_tunggu = 1;
            elseif ($masa_tunggu == '3-6 bulan') $v_masa_tunggu = 2;
            else $v_masa_tunggu = 3; // > 6 bulan

            // Konversi Kesesuaian Bidang ($X_2)
            $v_kesesuaian = ($kesesuaian == 'Sesuai') ? 1 : 0;

        } elseif ($request->status_alumni == 'Wirausaha') {
            $v_status = 2;
            $masa_tunggu = $request->w_masa_tunggu;
            $nama_instansi_usaha = $request->w_nama_usaha;
            $jabatan_jenis_usaha = $request->w_jenis_usaha; 
            $nama_univ_faktor = $request->w_penghasilan; 
            $kesesuaian = $request->w_kesesuaian;

            // Konversi Masa Tunggu Wirausaha ($X_1)
            if ($masa_tunggu == '<= 3 bulan') $v_masa_tunggu = 1;
            elseif ($masa_tunggu == '3-6 bulan') $v_masa_tunggu = 2;
            else $v_masa_tunggu = 3;

            // Konversi Kesesuaian Wirausaha ($X_2)
            $v_kesesuaian = ($kesesuaian == 'Sesuai') ? 1 : 0;

        } elseif ($request->status_alumni == 'Studi') {
            $v_status = 3;
            $nama_univ_faktor = $request->s_nama_univ;
            $prodi_jenjang = $request->s_prodi . ' - ' . $request->s_jenjang; 
            
        } elseif ($request->status_alumni == 'Belum Bekerja') {
            $v_status = 0;
            $nama_univ_faktor = $request->bk_penghambat; 
        }

        // Simpan ke Tabel Detail (kuesioner_details)
        KuesionerDetail::updateOrCreate(
            ['kuesioner_id' => $kuesioner->id],
            [
                'masa_tunggu' => $masa_tunggu,
                'v_masa_tunggu' => $v_masa_tunggu,
                'nama_instansi_usaha' => $nama_instansi_usaha,
                'jabatan_jenis_usaha' => $jabatan_jenis_usaha,
                'kesesuaian' => $kesesuaian,
                'v_kesesuaian' => $v_kesesuaian,
                'nama_univ_faktor' => $nama_univ_faktor,
                'prodi_jenjang' => $prodi_jenjang,
                'v_status' => $v_status, 
            ]
        );

        return redirect()->route('alumni.kuesioner.sukses');
    }
}