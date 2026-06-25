<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Clustering Alumni</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.4; font-size: 12px; }
        .judul-laporan { text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }
        
        /* Style Kotak Ringkasan */
        .grid-statistik { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .card-stat { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; text-align: center; border-radius: 8px; }
        .card-stat .angka { font-size: 16px; font-weight: bold; color: #4f46e5; }
        
        /* Style Tabel Utama */
        table.table-utama { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.table-utama th, table.table-utama td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        table.table-utama th { background-color: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        
        /* Badge Cluster */
        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; color: white; font-size: 10px; display: inline-block; }
        .bg-c1 { background-color: #4f46e5; }
        .bg-c2 { background-color: #f59e0b; }
        .bg-c3 { background-color: #f43f5e; }
        
        .tanda-tangan { float: right; margin-top: 30px; text-align: center; width: 200px; }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI DENGAN LOGO & ALAMAT BARU -->
    <table width="100%" style="border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px;">
        <tr>
            <!-- Kolom Logo (Sebelah Kiri) -->
            <td width="12%" style="text-align: center; vertical-align: middle;">
                @php
                    $pathAssets = public_path('assets/logo.png');
                    $pathImages = public_path('images/logo-smk.png');
                    $base64 = null;
                    
                    // Cek ketersediaan file logo di kedua folder
                    if (file_exists($pathAssets)) {
                        $path = $pathAssets;
                    } elseif (file_exists($pathImages)) {
                        $path = $pathImages;
                    } else {
                        $path = null;
                    }

                    // Konversi ke Base64 hanya jika file ada dan extension GD aktif (menghindari crash)
                    if ($path && extension_loaded('gd')) {
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $dataImg = @file_get_contents($path);
                        if ($dataImg !== false) {
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($dataImg);
                        }
                    }
                @endphp
                
                @if($base64)
                    <img src="{{ $base64 }}" style="width: 80px; height: auto;">
                @else
                    <!-- Tampilan pengganti yang rapi kalau extension GD di laptop belum aktif -->
                    <div style="width: 70px; height: 62px; border: 1px solid #cbd5e1; background: #f8fafc; font-size: 9px; padding-top: 15px; text-align: center; color: #64748b; font-weight: bold; border-radius: 4px; line-height: 1.2;">SMK<br>AL-HADI</div>
                @endif
            </td>
            
            <!-- Kolom Teks Kop Surat (Sebelah Kanan) -->
            <td width="88%" style="text-align: center; padding-right: 60px;">
                <h2 style="margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 0.5px;">SMK AL-HADI BANDUNG</h2>
                <p style="margin: 4px 0; font-size: 11px; font-weight: bold; color: #475569;">Sistem Informasi Penelusuran Tracer Study Berbasis Algoritma K-Means</p>
                <p style="margin: 2px 0 0 0; font-size: 10px; color: #64748b; font-style: italic;">Jl. AH. Nasution No.25, Karang Pamulang, Kec. Mandalajati, Kota Bandung, Jawa Barat 40194</p>
            </td>
        </tr>
    </table>

    <div class="judul-laporan">Laporan Hasil Analisis Clustering Alumni</div>

    <table class="grid-statistik">
        <tr>
            <td width="25%">
                <div class="card-stat">
                    <div class="angka">{{ $totalAlumni }}</div>
                    <div style="font-size: 10px; color: #64748b;">Total Responden</div>
                </div>
            </td>
            <td width="25%">
                <div class="card-stat">
                    <div class="angka" style="color: #4f46e5;">{{ $c1 }}</div>
                    <div style="font-size: 10px; color: #64748b;">C1 (Sesuai & Cepat)</div>
                </div>
            </td>
            <td width="25%">
                <div class="card-stat">
                    <div class="angka" style="color: #f59e0b;">{{ $c2 }}</div>
                    <div style="font-size: 10px; color: #64748b;">C2 (Tidak Sesuai)</div>
                </div>
            </td>
            <td width="25%">
                <div class="card-stat">
                    <div class="angka" style="color: #f43f5e;">{{ $c3 }}</div>
                    <div style="font-size: 10px; color: #64748b;">C3 (Belum Kerja/Studi)</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="table-utama">
        <thead>
            <tr>
                <th width="5%" style="text-align: center;">No</th>
                <th width="25%">Nama Alumni</th>
                <th width="25%">Jurusan</th>
                <th width="25%">Status Saat Ini</th>
                <th width="20%" style="text-align: center;">Hasil Cluster</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kuesioners as $index => $k)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $k->alumni->nama ?? '-' }}</strong></td>
                    <td>{{ $k->alumni->jurusan->nama_jurusan ?? '-' }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $k->status_alumni)) }}</td>
                    <td style="text-align: center;">
                        @if($k->detail && $k->detail->cluster !== null)
                            @if($k->detail->cluster == 0)
                                <span class="badge bg-c1">C1 - Sesuai & Cepat</span>
                            @elseif($k->detail->cluster == 1)
                                <span class="badge bg-c2">C2 - Tidak Sesuai</span>
                            @elseif($k->detail->cluster == 2)
                                <span class="badge bg-c3">C3 - Belum Bekerja</span>
                            @endif
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Belum Diproses</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="tanda-tangan">
        <p>Bandung, {{ $tanggal }}</p>
        <p style="margin-bottom: 60px;">Mengetahui,<br>Admin Tracer Study</p>
        <p>____________________</p>
    </div>

</body>
</html>