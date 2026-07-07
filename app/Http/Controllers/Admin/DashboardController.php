<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\User;
use App\Models\Kuesioner; // Wajib di-import agar model Kuesioner bisa dibaca
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung hanya user dengan role 'alumni'
        $totalAlumni = User::where('role', 'alumni')->count();
        
        // 2. Hitung jumlah responden asli dari data kuesioner yang sudah selesai diisi
        $totalResponden = Kuesioner::where('is_selesai', true)->count(); 

        // ini buat munculin jml alumni per taun
        $tahunLulus = Alumni::select('tahun_lulus')
    ->selectRaw('COUNT(*) as total')
    ->groupBy('tahun_lulus')
    ->orderBy('tahun_lulus', 'desc')
    ->get();

        // ==================== FIX QUERY GRAFIK STATUS ALUMNI ====================
        // Kita sesuaikan nama kolom menjadi 'status_alumni' dan value sesuai isi phpMyAdmin lu
        $statusBekerja = Kuesioner::where('is_selesai', true)->where('status_alumni', 'Bekerja')->count();
        $statusWirausaha = Kuesioner::where('is_selesai', true)->where('status_alumni', 'Wirausaha')->count();
        $statusStudi = Kuesioner::where('is_selesai', true)->where('status_alumni', 'Studi')->count();
        $statusBelumKerja = Kuesioner::where('is_selesai', true)->where('status_alumni', 'Belum Bekerja')->count();
        // ============================================================================

        // 3. Return ke view dengan membawa semua variabel data baru ke file blade
        return view('dashboard', compact(
            'totalAlumni', 
            'totalResponden',
            'statusBekerja',
            'statusWirausaha',
            'statusStudi',
            'statusBelumKerja',
            'tahunLulus'
        ));
    }
}