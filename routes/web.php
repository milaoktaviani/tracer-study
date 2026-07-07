<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\KuesionerController as AdminKuesioner;
use App\Http\Controllers\MasterPertanyaanController;
use App\Http\Controllers\Alumni\KuesionerController as AlumniKuesioner;
use App\Http\Controllers\Alumni\ProfileController as AlumniProfile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// ROUTE OTOMATIS (Biar pas login langsung lempar sesuai role)
Route::get('/dashboard', function () {
    if (Auth::user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('alumni.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- GROUP ROUTE UNTUK ADMIN ---
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Manajemen Alumni (CRUD oleh Admin)
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/create', [AlumniController::class, 'create'])->name('alumni.create'); 
    Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni.store');   
    Route::get('/alumni/tahun/{tahun}', [AlumniController::class, 'detailTahun'])
    ->name('alumni.tahun');       
    Route::get('/alumni/{id}', [AlumniController::class, 'show'])->name('alumni.show');        
    
    // --- TAMBAHAN ROUTE EDIT & UPDATE ALUMNI ---
    Route::get('/alumni/{id}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/alumni/{id}', [AlumniController::class, 'update'])->name('alumni.update');
    // -------------------------------------------

    Route::delete('/alumni/{id}', [AlumniController::class, 'destroy'])->name('alumni.destroy'); 

    // =======================================================================
    // MANAJEMEN KUESIONER & CLUSTERING K-MEANS ADMIN (FIXED & ANTI BENTROK)
    // =======================================================================
    
    // 1. Halaman utama data kuesioner mentah
    Route::get('/kuesioner', [AdminKuesioner::class, 'index'])->name('kuesioner.index');
    
    // 2. HALAMAN BARU: Jalur GET untuk MENAMPILKAN hasil analisis cluster (C1, C2, C3)
    Route::get('/kuesioner/cluster', [AdminKuesioner::class, 'viewCluster'])->name('kuesioner.cluster.view');
    
    // ✨ BARU: Jalur GET untuk CETAK LAPORAN PDF ALUMNI & CLUSTER
    Route::get('/kuesioner/cluster/cetak', [AdminKuesioner::class, 'cetakPdf'])->name('kuesioner.cluster.cetak');
    
    // 3. Jalur POST untuk PROSES hitung rumus K-Means
    Route::post('/kuesioner/cluster', [AdminKuesioner::class, 'prosesClustering'])->name('kuesioner.cluster');
    
    // 4. Jalur POST untuk RESET hasil cluster kembali jadi null
    Route::post('/kuesioner/cluster-reset', [AdminKuesioner::class, 'resetClustering'])->name('kuesioner.cluster.reset');
    
    // 5. Detail Jawaban Kuesioner Alumni (Taruh paling bawah agar tidak menganggap kata 'cluster' sebagai ID)
    Route::get('/kuesioner/{id}', [AdminKuesioner::class, 'show'])->name('kuesioner.show'); 

    // =======================================================================

    Route::resource('master-kuesioner', MasterPertanyaanController::class);
});

// --- GROUP ROUTE UNTUK ALUMNI ---
Route::middleware(['auth', 'verified'])->prefix('alumni')->name('alumni.')->group(function () {
    
    // Dashboard Alumni
    Route::get('/dashboard', function () {
        $alumni = Auth::user()->alumni;
        
        // Mengambil data kuesioner berdasarkan NIS alumni yang login
        $kuesioner = \App\Models\Kuesioner::where('nis', $alumni->nis)->first();

        return view('alumni.dashboard', [
            'alumni' => $alumni,
            'kuesioner' => $kuesioner
        ]);
    })->name('dashboard');

    // Edit Profil & Password Alumni
    Route::get('/profile/edit', [AlumniProfile::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [AlumniProfile::class, 'update'])->name('profile.update');

    // Form Kuesioner Alumni
    Route::get('/kuesioner', [AlumniKuesioner::class, 'index'])->name('kuesioner.index');
    Route::post('/kuesioner', [AlumniKuesioner::class, 'store'])->name('kuesioner.store');

    // Halaman Sukses After Mengisi Kuesioner
    Route::get('/kuesioner/sukses', function() {
        return view('alumni.sukses');
    })->name('kuesioner.sukses');
});

// --- ROUTE PROFILE (BAWAAN LARAVEL BREEZE) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit_breeze');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update_breeze');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';