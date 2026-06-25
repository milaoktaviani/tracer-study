<x-app-layout>
    <div class="min-h-screen bg-slate-100 py-6 md:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-[#0B1B3A] via-[#102A56] to-[#1E40AF] rounded-3xl p-5 md:p-7 shadow-xl shadow-blue-950/10 mb-6 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div>
                        <a href="{{ route('admin.kuesioner.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-sm font-bold transition mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali
                        </a>

                        <p class="text-xs font-black uppercase tracking-widest text-sky-200 mb-2">
                            Analisis Tracer Study
                        </p>

                        <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                            Hasil Analisis Clustering Alumni
                        </h2>

                        <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                            Hasil pengelompokan alumni berdasarkan status, kesesuaian bidang, dan masa tunggu kerja.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 w-full lg:w-auto">
                        <a href="{{ route('admin.kuesioner.cluster.cetak') }}"
                           target="_blank"
                           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-black shadow-lg transition">
                            Cetak PDF
                        </a>

                        <form action="{{ url('/admin/kuesioner/cluster') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-white text-blue-700 hover:bg-blue-50 text-sm font-black shadow-lg transition">
                                Cluster
                            </button>
                        </form>

                        <form action="{{ route('admin.kuesioner.cluster.reset') }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin reset cluster?')">
                            @csrf
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-black shadow-lg transition">
                                Reset
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-blue-600 text-white rounded-3xl shadow-md">
                    <p class="text-sm font-bold">
                        Clustering berhasil diperbarui. Data alumni telah disinkronisasi berdasarkan indikator kuesioner.
                    </p>
                </div>
            @endif

            <!-- CLUSTER INFO -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="inline-flex mb-3 px-3 py-1.5 bg-blue-600 text-white text-xs font-black rounded-xl">C1</span>
                    <h4 class="font-black text-slate-900 text-sm">Bekerja / Wirausaha Sesuai & Cepat</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Alumni bekerja/wirausaha sesuai jurusan dan masa tunggu cepat, yaitu ≤ 3 bulan.
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="inline-flex mb-3 px-3 py-1.5 bg-amber-500 text-white text-xs font-black rounded-xl">C2</span>
                    <h4 class="font-black text-slate-900 text-sm">Bekerja / Wirausaha Tidak Sesuai / Lama</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Alumni bekerja/wirausaha tidak sesuai jurusan atau masa tunggu lebih dari 3 bulan.
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="inline-flex mb-3 px-3 py-1.5 bg-rose-500 text-white text-xs font-black rounded-xl">C3</span>
                    <h4 class="font-black text-slate-900 text-sm">Belum Bekerja / Melanjutkan Studi</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Alumni yang belum bekerja atau sedang melanjutkan pendidikan.
                    </p>
                </div>
            </div>

            <!-- MOBILE CARD -->
            <div class="space-y-4 lg:hidden">
                @forelse($kuesioners as $k)
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-black text-slate-900 text-base">
                                    {{ $k->alumni->nama ?? '-' }}
                                </h3>

                                <span class="inline-flex mt-2 px-3 py-1 rounded-xl bg-slate-100 text-slate-700 text-xs font-black uppercase">
                                    {{ str_replace('_', ' ', $k->status_alumni) }}
                                </span>
                            </div>

                            @if($k->detail && $k->detail->cluster !== null)
                                @if($k->detail->cluster == 0)
                                    <span class="px-4 py-2 bg-blue-600 text-white text-xs font-black rounded-xl">C1</span>
                                @elseif($k->detail->cluster == 1)
                                    <span class="px-4 py-2 bg-amber-500 text-white text-xs font-black rounded-xl">C2</span>
                                @elseif($k->detail->cluster == 2)
                                    <span class="px-4 py-2 bg-rose-500 text-white text-xs font-black rounded-xl">C3</span>
                                @endif
                            @else
                                <span class="px-3 py-2 bg-slate-100 text-slate-400 text-xs font-black rounded-xl">
                                    Belum
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('admin.kuesioner.show', $k->id) }}"
                           class="mt-4 block text-center px-4 py-3 bg-blue-50 text-blue-700 font-black rounded-2xl text-sm">
                            Lihat Detail
                        </a>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 text-center text-slate-400 font-bold">
                        Belum ada data hasil clustering.
                    </div>
                @endforelse
            </div>

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-white uppercase bg-gradient-to-r from-[#0B1B3A] via-[#102A56] to-[#1E40AF] font-black tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Nama Alumni</th>
                                <th class="px-6 py-4">Status Alumni</th>
                                <th class="px-6 py-4 text-center">Hasil Pengelompokan</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($kuesioners as $k)
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="px-6 py-4">
                                        <span class="font-black text-slate-900 text-base block">
                                            {{ $k->alumni->nama ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase bg-slate-100 text-slate-700">
                                            {{ str_replace('_', ' ', $k->status_alumni) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($k->detail && $k->detail->cluster !== null)
                                            @if($k->detail->cluster == 0)
                                                <span class="inline-flex px-4 py-2 bg-blue-600 text-white text-xs font-black rounded-xl shadow-sm">C1</span>
                                            @elseif($k->detail->cluster == 1)
                                                <span class="inline-flex px-4 py-2 bg-amber-500 text-white text-xs font-black rounded-xl shadow-sm">C2</span>
                                            @elseif($k->detail->cluster == 2)
                                                <span class="inline-flex px-4 py-2 bg-rose-500 text-white text-xs font-black rounded-xl shadow-sm">C3</span>
                                            @endif
                                        @else
                                            <span class="text-xs font-bold text-slate-400 italic">Belum Diproses</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.kuesioner.show', $k->id) }}"
                                           class="inline-flex items-center px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-black rounded-xl text-xs transition">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-medium italic bg-slate-50/50">
                                        Belum ada data hasil clustering.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>