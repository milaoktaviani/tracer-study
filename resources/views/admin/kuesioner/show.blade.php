<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Tracer Study Alumni') }}
            </h2>
            <!-- PERBAIKAN TOMBOL KEMBALI: Diarahkan ke halaman index kuesioner utama -->
            <a href="{{ route('admin.kuesioner.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-sm font-bold rounded-xl border border-slate-200 shadow-sm transition gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Data Kuesioner
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="text-xs font-black text-indigo-600 uppercase tracking-widest block mb-1">Nama Alumni</span>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ $kuesioner->alumni->nama }}</h1>
                    <p class="text-sm text-slate-400 font-medium mt-1">Sistem Informasi Alumni & Tracer Study</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full md:w-auto">
                    <div class="bg-slate-50 p-3 rounded-2xl border border-slate-100 flex-1 sm:flex-none">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Status Saat Ini</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black tracking-wide uppercase
                            {{ strtoupper($kuesioner->status_alumni) == 'BEKERJA' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                            {{ strtoupper($kuesioner->status_alumni) == 'WIRAUSAHA' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                            {{ strtoupper($kuesioner->status_alumni) == 'STUDI' ? 'bg-purple-50 text-purple-700 border border-purple-100' : '' }}
                            {{ strtoupper($kuesioner->status_alumni) == 'BELUM_KERJA' || strtoupper($kuesioner->status_alumni) == 'BELUM BEKERJA' || strtoupper($kuesioner->status_alumni) == 'BELUM_BEKERJA' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}">
                            {{ str_replace('_', ' ', $kuesioner->status_alumni) }}
                        </span>
                    </div>

                    @if($kuesioner->detail && $kuesioner->detail->cluster !== null)
                        <div class="bg-indigo-50/50 p-3 rounded-2xl border border-indigo-100 flex-1 sm:flex-none">
                            <span class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider block mb-0.5">Cluster K-Means</span>
                            @if($kuesioner->detail->cluster === 0 || $kuesioner->detail->cluster == '0')
                                <span class="inline-flex items-center px-3 py-1 bg-indigo-600 text-white text-xs font-black rounded-xl shadow-sm">Cluster C1</span>
                            @elseif($kuesioner->detail->cluster === 1 || $kuesioner->detail->cluster == '1')
                                <span class="inline-flex items-center px-3 py-1 bg-amber-500 text-white text-xs font-black rounded-xl shadow-sm">Cluster C2</span>
                            @elseif($kuesioner->detail->cluster === 2 || $kuesioner->detail->cluster == '2')
                                <span class="inline-flex items-center px-3 py-1 bg-rose-500 text-white text-xs font-black rounded-xl shadow-sm">Cluster C3</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 bg-slate-600 text-white text-xs font-black rounded-xl shadow-sm">Cluster {{ $kuesioner->detail->cluster }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-base font-black text-slate-800">Variabel Hasil & Informasi Kuesioner</h3>
                </div>

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1 p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">
                            {{ strtoupper($kuesioner->status_alumni) == 'STUDI' ? 'Nama Kampus / Universitas' : 'Nama Instansi / Usaha' }}
                        </span>
                        <p class="text-base font-bold text-slate-800">
                            @if(strtoupper($kuesioner->status_alumni) == 'STUDI')
                                {{ $kuesioner->detail->nama_univ_faktor ?? '-' }}
                            @else
                                {{ $kuesioner->detail->nama_instansi_usaha ?? '-' }}
                            @endif
                        </p>
                    </div>

                    <!-- BOX DUA: SEKARANG DINAMIS MENGIKUTI STATUS STUDI/KULIAH ALUMNI -->
                    <div class="space-y-1 p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">
                            {{ strtoupper($kuesioner->status_alumni) == 'STUDI' ? 'Program Studi / Jurusan Kuliah' : 'Jabatan / Jenis Usaha' }}
                        </span>
                        <p class="text-base font-bold text-slate-800">
                            @if(strtoupper($kuesioner->status_alumni) == 'STUDI')
                                {{ $kuesioner->detail->prodi_jenjang ?? '-' }}
                            @else
                                {{ $kuesioner->detail->jabatan_jenis_usaha ?? '-' }}
                            @endif
                        </p>
                    </div>

                    <div class="space-y-1 p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Masa Tunggu Kerja (Variabel X1)</span>
                        <div class="flex items-center gap-3 mt-1">
                            @php
                                $mt_text = trim($kuesioner->detail->masa_tunggu ?? '-');
                                
                                if (str_contains($mt_text, 'codebase')) {
                                    $mt_text = str_replace('codebase', 'bulan', $mt_text);
                                }

                                $st = strtoupper(trim($kuesioner->status_alumni));
                                
                                if ($st == 'BEKERJA' || $st == 'WIRAUSAHA') {
                                    if (str_contains($mt_text, '<= 3') || str_contains($mt_text, '<=3') || str_contains($mt_text, '3 bulan')) {
                                        $x1_bobot = '3.0';
                                    } elseif (str_contains($mt_text, '3-6') || str_contains($mt_text, '3 s/d 6')) {
                                        $x1_bobot = '2.0';
                                    } else {
                                        $x1_bobot = '1.0';
                                    }
                                } else {
                                    $x1_bobot = '0.0';
                                    $mt_text = 'Belum Bekerja';
                                }
                            @endphp
                            <span class="text-base font-extrabold text-slate-800">{{ $mt_text }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 bg-slate-200 text-slate-700 text-[10px] font-black rounded-md">
                                Bobot Nilai: {{ $x1_bobot }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-1 p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Kesesuaian Bidang (Variabel X2)</span>
                        <div class="flex items-center gap-3 mt-1">
                            @php
                                $ks_text = strtoupper(trim($kuesioner->detail->kesesuaian_bidang ?? $kuesioner->detail->kesesuaian ?? ''));
                                $st = strtoupper(trim($kuesioner->status_alumni));
                                
                                $isSesuai = str_contains($ks_text, 'SESUAI') && !str_contains($ks_text, 'TIDAK') && ($st == 'BEKERJA' || $st == 'WIRAUSAHA');
                                $x2_bobot = $isSesuai ? '3.0' : (($st == 'BEKERJA' || $st == 'WIRAUSAHA') ? '1.0' : '0.0');
                            @endphp
                            
                            @if($isSesuai)
                                <span class="inline-flex items-center text-emerald-600 font-black text-sm gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sesuai
                                </span>
                            @else
                                <span class="inline-flex items-center text-slate-400 font-black text-sm gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Tidak Sesuai / NA
                                </span>
                            @endif
                            
                            <span class="inline-flex items-center px-2 py-0.5 bg-slate-200 text-slate-700 text-[10px] font-black rounded-md">
                                Bobot Nilai: {{ $x2_bobot }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="space-y-1 p-4 rounded-2xl bg-slate-50/50 border border-slate-100/50 md:col-span-2">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Status Kelulusan (Variabel X3)</span>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-sm font-black text-slate-700 tracking-wide uppercase">{{ str_replace('_', ' ', $kuesioner->status_alumni) }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 bg-slate-200 text-slate-700 text-[10px] font-black rounded-md">
                                @php
                                    $x3_bobot = '1.0';
                                    $st = strtoupper(trim($kuesioner->status_alumni));
                                    if($st == 'BEKERJA' || $st == 'WIRAUSAHA') $x3_bobot = '3.0';
                                    elseif($st == 'STUDI') $x3_bobot = '2.0';
                                @endphp
                                Bobot Nilai: {{ $x3_bobot }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>