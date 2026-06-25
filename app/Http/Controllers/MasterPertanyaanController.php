<?php

namespace App\Http\Controllers;

// INI YANG PENTING BIAR GAK MERAH LAGI
use Illuminate\Http\Request;
use App\Models\MasterPertanyaan;
use App\Models\PilihanJawaban;

class MasterPertanyaanController extends Controller
{
    /**
     * Menampilkan daftar pertanyaan (opsional)
     */
    public function index()
    {
        $pertanyaans = MasterPertanyaan::with('pilihanJawaban')->get();
        return view('admin.master-kuesioner.index', compact('pertanyaans'));
    }

    /**
     * Menampilkan form tambah pertanyaan
     */
    public function create()
    {
        return view('admin.master-kuesioner.create');
    }

    /**
     * Menyimpan data pertanyaan dan opsi jawaban ke database
     */
    public function store(Request $request)
    {
        // Validasi inputan form
        $request->validate([
            'teks_pertanyaan' => 'required',
            'kategori' => 'required', // Masa Tunggu / Kesesuaian / Status
            'opsi.*' => 'required',
            'skor.*' => 'required|numeric',
        ]);

        // 1. Simpan Pertanyaan ke tabel master_pertanyaans
        $pertanyaan = MasterPertanyaan::create([
            'teks_pertanyaan' => $request->teks_pertanyaan,
            'kategori' => $request->kategori,
            'kode_pertanyaan' => $request->kode_pertanyaan ?? 'UMUM', // Kasih default kalau kosong
            'tipe_input' => 'radio', // Karena buat scoring K-Means, rata-rata pake radio button
        ]);

        // 2. Simpan Opsi & Skornya ke tabel pilihan_jawabans (Looping)
        if ($request->has('opsi')) {
            foreach ($request->opsi as $key => $opsi) {
                $pertanyaan->pilihanJawaban()->create([
                    'teks_pilihan' => $opsi,
                    'bobot' => $request->skor[$key],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pertanyaan Berhasil Ditambahkan!');
    }
}