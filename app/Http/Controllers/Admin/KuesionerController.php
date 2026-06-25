<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuesioner;
use App\Models\KuesionerDetail; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// ✨ TAMBAHAN: Import facade DomPDF untuk mencetak laporan
use Barryvdh\DomPDF\Facade\Pdf;

class KuesionerController extends Controller
{
    public function index()
    {
        $kuesioners = Kuesioner::with(['alumni', 'detail'])->get();
        return view('admin.kuesioner.index', compact('kuesioners'));
    }

    public function viewCluster()
    {
        $kuesioners = Kuesioner::with(['alumni', 'detail'])->get();
        return view('admin.kuesioner.cluster', compact('kuesioners'));
    }

    public function show($id)
    {
        $kuesioner = Kuesioner::with(['alumni', 'detail'])->findOrFail($id);
        return view('admin.kuesioner.show', compact('kuesioner'));
    }

    // LOGIKA PROSES CLUSTERING + AUTOMATIC DATA CLEANING (ANTI-TYPO CODEBASE)
    public function prosesClustering(Request $request)
    {
        $dataset = KuesionerDetail::all();
    
        if ($dataset->isEmpty()) {
            return back()->with('error', 'Gagal clustering, data kuesioner masih kosong!');
        }
    
        try {
            $points = [];
    
            foreach ($dataset as $data) {
                $statusCluster = in_array((int) $data->v_status, [1, 2]) ? 1 : 0;

                $points[$data->id] = [
                    (float) $data->v_masa_tunggu,
                    (float) $data->v_kesesuaian,
                    (float) $statusCluster,
                ];
            }
    
            // Centroid awal sesuai rancangan pada BAB III
            $centroids = [
                0 => [1, 1, 1], // C1
                1 => [3, 0, 1], // C2
                2 => [0, 0, 0], // C3
            ];
    
            $assignments = [];
            $maxIterations = 100;
    
            for ($i = 0; $i < $maxIterations; $i++) {
                $newAssignments = [];
    
                foreach ($points as $id => $point) {
                    $nearestCluster = null;
                    $nearestDistance = PHP_FLOAT_MAX;
    
                    foreach ($centroids as $cluster => $centroid) {
                        // Perhitungan Euclidean Distance
                        $distance = sqrt(
                            pow($point[0] - $centroid[0], 2) +
                            pow($point[1] - $centroid[1], 2) +
                            pow($point[2] - $centroid[2], 2)
                        );
    
                        if ($distance < $nearestDistance) {
                            $nearestDistance = $distance;
                            $nearestCluster = $cluster;
                        }
                    }
    
                    $newAssignments[$id] = $nearestCluster;
                }
    
                if ($newAssignments === $assignments) {
                    break;
                }
    
                $assignments = $newAssignments;
    
                foreach ($centroids as $cluster => $centroid) {
                    $clusterPoints = [];
    
                    foreach ($assignments as $id => $assignedCluster) {
                        if ($assignedCluster === $cluster) {
                            $clusterPoints[] = $points[$id];
                        }
                    }
    
                    if (count($clusterPoints) > 0) {
                        $centroids[$cluster] = [
                            array_sum(array_column($clusterPoints, 0)) / count($clusterPoints),
                            array_sum(array_column($clusterPoints, 1)) / count($clusterPoints),
                            array_sum(array_column($clusterPoints, 2)) / count($clusterPoints),
                        ];
                    }
                }
            }
    
            foreach ($assignments as $id => $cluster) {
                KuesionerDetail::where('id', $id)->update([
                    'cluster' => $cluster,
                ]);
            }
    
            return redirect('/admin/kuesioner/cluster')
                ->with('success', 'Clustering berhasil diperbarui menggunakan algoritma K-Means.');
    
        } catch (\Exception $e) {
            Log::error('Clustering Error: ' . $e->getMessage());
    
            return back()->with('error', 'Terjadi kesalahan sistem saat memproses data: ' . $e->getMessage());
        }
    }

    public function resetClustering()
    {
        KuesionerDetail::whereNotNull('cluster')->update([
            'cluster' => null
        ]);

        return redirect('/admin/kuesioner/cluster')->with('success', 'Data hasil clustering berhasil di-reset!');
    }

    // ✨ TAMBAHAN FITUR: Fungsi Cetak Laporan PDF Hasil Analisis Clustering
    public function cetakPdf()
    {
        // 1. Ambil seluruh data kuesioner beserta relasi data alumni, data jurusan, dan detail hasil cluster-nya
        $kuesioners = Kuesioner::with(['alumni.jurusan', 'detail'])->get();

        // 2. Kalkulasi ringkasan statistik jumlah data per cluster (0=C1, 1=C2, 2=C3) untuk bagian atas dokumen
        $totalAlumni = $kuesioners->count();
        $c1 = $kuesioners->where('detail.cluster', 0)->count();
        $c2 = $kuesioners->where('detail.cluster', 1)->count();
        $c3 = $kuesioners->where('detail.cluster', 2)->count();

        // 3. Masukkan data ke array untuk dikirim ke struktur HTML/View PDF
        $data = [
            'kuesioners' => $kuesioners,
            'totalAlumni' => $totalAlumni,
            'c1' => $c1,
            'c2' => $c2,
            'c3' => $c3,
            'tanggal' => date('d F Y') // Format tanggal hari ini otomatis berbahasa formal
        ];

        // 4. Membaca view cetak khusus dan mengatur posisi kertas menjadi A4 Landscape (Melebar) agar tabel aman tidak kepotong
        $pdf = Pdf::loadView('admin.kuesioner.laporan_pdf', $data)
                  ->setPaper('a4', 'landscape');

        // 5. Tampilkan pratinjau PDF langsung ke browser (bisa langsung dicetak/unduh disana)
        return $pdf->stream('Laporan_Hasil_Clustering_Alumni_' . date('Ymd') . '.pdf');
    }
}