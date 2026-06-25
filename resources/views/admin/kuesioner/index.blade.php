<x-app-layout>
    <div class="min-h-screen bg-slate-100 py-6 md:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER PAGE -->
            <div class="bg-gradient-to-r from-[#0B1B3A] via-[#102A56] to-[#1E40AF] rounded-3xl p-5 md:p-7 shadow-xl shadow-blue-950/10 mb-6 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div>
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-sm font-bold transition mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali
                        </a>

                        <p class="text-xs font-black uppercase tracking-widest text-sky-200 mb-2">
                            Admin Tracer Study
                        </p>

                        <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                            Data Jawaban Kuesioner Alumni
                        </h2>

                        <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                            Ringkasan data responden, status alumni, dan detail jawaban kuesioner tracer study.
                        </p>
                    </div>

                    <form action="{{ route('admin.kuesioner.cluster') }}"
                          method="POST"
                          onsubmit="return confirm('Jalankan proses clustering K-Means pada seluruh data kuesioner saat ini?')">
                        @csrf
                        <button type="submit"
                                class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-blue-700 hover:bg-blue-50 text-sm font-black shadow-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            </svg>
                            Jalankan Clustering
                        </button>
                    </form>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mb-6">
                <div class="bg-white p-4 md:p-5 rounded-3xl shadow-sm border border-slate-200">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[10px] md:text-xs text-slate-400 font-black uppercase tracking-widest">
                                Total Responden
                            </p>
                            <h3 class="text-2xl md:text-3xl font-black text-slate-900 mt-2">
                                {{ $kuesioners->count() }}
                            </h3>
                        </div>
                        <div class="hidden sm:flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 md:p-5 rounded-3xl shadow-sm border border-slate-200">
                    <p class="text-[10px] md:text-xs text-slate-400 font-black uppercase tracking-widest">Bekerja</p>
                    <h3 class="text-2xl md:text-3xl font-black text-blue-600 mt-2">
                        {{ $kuesioners->filter(fn($item) => strtoupper($item->status_alumni) == 'BEKERJA')->count() }}
                    </h3>
                </div>

                <div class="bg-white p-4 md:p-5 rounded-3xl shadow-sm border border-slate-200">
                    <p class="text-[10px] md:text-xs text-slate-400 font-black uppercase tracking-widest">Wirausaha</p>
                    <h3 class="text-2xl md:text-3xl font-black text-emerald-600 mt-2">
                        {{ $kuesioners->filter(fn($item) => strtoupper($item->status_alumni) == 'WIRAUSAHA')->count() }}
                    </h3>
                </div>

                <div class="bg-white p-4 md:p-5 rounded-3xl shadow-sm border border-slate-200">
                    <p class="text-[10px] md:text-xs text-slate-400 font-black uppercase tracking-widest">Studi & Belum Kerja</p>
                    <h3 class="text-2xl md:text-3xl font-black text-purple-600 mt-2">
                        {{ $kuesioners->filter(fn($item) => in_array(strtoupper($item->status_alumni), ['STUDI', 'BELUM_KERJA', 'BELUM BEKERJA']))->count() }}
                    </h3>
                </div>
            </div>

            <!-- MOBILE CARD LIST -->
            <div class="space-y-4 lg:hidden">
                @forelse($kuesioners as $k)
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-black text-slate-900 text-base">
                                    {{ $k->alumni->nama }}
                                </h3>

                                <span class="inline-flex mt-2 items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold tracking-wide uppercase
                                    {{ strtoupper($k->status_alumni) == 'BEKERJA' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                                    {{ strtoupper($k->status_alumni) == 'WIRAUSAHA' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                    {{ strtoupper($k->status_alumni) == 'STUDI' ? 'bg-purple-50 text-purple-700 border border-purple-100' : '' }}
                                    {{ strtoupper($k->status_alumni) == 'BELUM_KERJA' || strtoupper($k->status_alumni) == 'BELUM BEKERJA' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}">
                                    {{ str_replace('_', ' ', $k->status_alumni) }}
                                </span>
                            </div>

                            <a href="{{ route('admin.kuesioner.show', $k->id) }}"
                               class="px-3 py-2 rounded-xl bg-blue-600 text-white text-xs font-black">
                                Detail
                            </a>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-3 text-sm">
                            <div class="p-3 rounded-2xl bg-slate-50">
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Detail Info</p>

                                @if(strtoupper($k->status_alumni) == 'BEKERJA')
                                    <p class="font-bold text-slate-800">{{ $k->detail->nama_instansi_usaha ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $k->detail->jabatan_jenis_usaha ?? '-' }}</p>
                                @elseif(strtoupper($k->status_alumni) == 'WIRAUSAHA')
                                    <p class="font-bold text-slate-800">{{ $k->detail->nama_instansi_usaha ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Sektor Usaha Mandiri</p>
                                @elseif(strtoupper($k->status_alumni) == 'STUDI')
                                    <p class="font-bold text-slate-800">{{ $k->detail->nama_univ_faktor ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $k->detail->prodi_jenjang ?? 'Pendidikan Lanjutan' }}</p>
                                @else
                                    <p class="font-medium text-slate-600">{{ $k->detail->nama_univ_faktor ?? '-' }}</p>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3 rounded-2xl bg-slate-50">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Masa Tunggu</p>
                                    <p class="font-bold text-slate-800">{{ $k->detail->masa_tunggu ?? '-' }}</p>
                                </div>

                                <div class="p-3 rounded-2xl bg-slate-50">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Kesesuaian</p>

                                    @if($k->detail && $k->detail->v_kesesuaian == 1)
                                        <p class="font-bold text-emerald-600">Sesuai</p>
                                    @else
                                        <p class="font-bold text-slate-500">Tidak Sesuai</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 text-center text-slate-400 font-bold">
                        Data kuesioner belum ada.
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
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Detail Info</th>
                                <th class="px-6 py-4">Masa Tunggu</th>
                                <th class="px-6 py-4">Kesesuaian</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($kuesioners as $k)
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="px-6 py-4">
                                        <span class="font-black text-slate-800 text-base block">
                                            {{ $k->alumni->nama }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold tracking-wide uppercase
                                            {{ strtoupper($k->status_alumni) == 'BEKERJA' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                                            {{ strtoupper($k->status_alumni) == 'WIRAUSAHA' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                            {{ strtoupper($k->status_alumni) == 'STUDI' ? 'bg-purple-50 text-purple-700 border border-purple-100' : '' }}
                                            {{ strtoupper($k->status_alumni) == 'BELUM_KERJA' || strtoupper($k->status_alumni) == 'BELUM BEKERJA' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}">
                                            {{ str_replace('_', ' ', $k->status_alumni) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-slate-600">
                                        @if(strtoupper($k->status_alumni) == 'BEKERJA')
                                            <div class="text-slate-800 font-bold text-sm">{{ $k->detail->nama_instansi_usaha ?? '-' }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $k->detail->jabatan_jenis_usaha ?? '-' }}</div>
                                        @elseif(strtoupper($k->status_alumni) == 'WIRAUSAHA')
                                            <div class="text-slate-800 font-bold text-sm">{{ $k->detail->nama_instansi_usaha ?? '-' }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5">Sektor Usaha Mandiri</div>
                                        @elseif(strtoupper($k->status_alumni) == 'STUDI')
                                            <div class="text-slate-800 font-bold text-sm">{{ $k->detail->nama_univ_faktor ?? '-' }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $k->detail->prodi_jenjang ?? 'Pendidikan Lanjutan' }}</div>
                                        @else
                                            <span class="text-slate-400 font-medium italic">Ket:</span> {{ $k->detail->nama_univ_faktor ?? '-' }}
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 font-bold text-slate-700 text-xs">
                                        {{ $k->detail->masa_tunggu ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($k->detail && $k->detail->v_kesesuaian == 1)
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                Sesuai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                Tidak Sesuai
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.kuesioner.show', $k->id) }}"
                                           class="inline-flex items-center px-4 py-2 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 text-slate-700 font-bold rounded-xl border border-slate-200 hover:border-blue-100 transition text-xs shadow-sm">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium italic bg-slate-50/50">
                                        Data kuesioner belum ada.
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