<x-app-layout>

    <div class="max-w-7xl mx-auto p-3 sm:p-5 md:p-8">
    
        <!-- Tombol Kembali -->
        <div class="mb-5">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 text-sm md:text-base bg-blue-600 hover:bg-blue-700 text-white rounded-xl md:rounded-2xl font-semibold transition shadow-md hover:shadow-lg">
    
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 md:w-5 md:h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
    
                Kembali
            </a>
        </div>
    
        <!-- HEADER -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl md:rounded-3xl p-5 md:p-8 text-white shadow-xl mb-6">
    
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
    
                <div>
    
                    <p class="uppercase tracking-widest text-[10px] md:text-xs font-bold text-blue-100">
                        Data Alumni
                    </p>
    
                    <h1 class="text-2xl md:text-4xl font-black mt-2 leading-tight">
                        Alumni Tahun Lulus {{ $tahun }}
                    </h1>
    
                    <p class="mt-2 text-sm md:text-base text-blue-100">
                        Menampilkan seluruh data alumni tahun lulus {{ $tahun }}
                    </p>
    
                </div>
    
                <div class="bg-white/20 backdrop-blur rounded-2xl px-5 py-4 w-full md:w-auto">
    
                    <p class="text-xs uppercase tracking-widest text-blue-100">
                        Total Alumni
                    </p>
    
                    <h2 class="text-3xl md:text-4xl font-black">
                        {{ $alumni->count() }}
                    </h2>
    
                </div>
    
            </div>
    
        </div>
    
        <!-- CARD TABEL -->
        <div class="bg-white rounded-2xl md:rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    
            <div class="px-4 md:px-8 py-4 md:py-6 border-b border-slate-200">
    
                <h2 class="text-lg md:text-xl font-black text-slate-800">
                    Daftar Alumni
                </h2>
    
                <p class="text-sm text-slate-500 mt-1">
                    Detail alumni berdasarkan tahun kelulusan {{ $tahun }}
                </p>
    
            </div>
    
            <div class="overflow-x-auto">
    
                <table class="w-full min-w-[650px]">
    
                    <thead>
    
                        <tr class="bg-blue-600 text-white">
    
                            <th class="px-4 md:px-6 py-4 text-left text-sm font-bold">
                                No
                            </th>
    
                            <th class="px-4 md:px-6 py-4 text-left text-sm font-bold">
                                NIS
                            </th>
    
                            <th class="px-4 md:px-6 py-4 text-left text-sm font-bold">
                                Nama Alumni
                            </th>
    
                            <th class="px-4 md:px-6 py-4 text-left text-sm font-bold">
                                Jurusan
                            </th>
    
                        </tr>
    
                    </thead>
    
                    <tbody>
    
                        @forelse($alumni as $index => $a)
    
                        <tr class="border-b hover:bg-blue-50 transition">
    
                            <td class="px-4 md:px-6 py-4 text-sm font-semibold text-slate-600">
                                {{ $index + 1 }}
                            </td>
    
                            <td class="px-4 md:px-6 py-4 text-sm font-mono font-semibold text-slate-700">
                                {{ $a->nis }}
                            </td>
    
                            <td class="px-4 md:px-6 py-4 text-sm font-semibold text-slate-900">
                                {{ $a->nama }}
                            </td>
    
                            <td class="px-4 md:px-6 py-4 text-sm text-slate-600">
                                {{ $a->jurusan->nama_jurusan ?? '-' }}
                            </td>
    
                        </tr>
    
                        @empty
    
                        <tr>
    
                            <td colspan="4"
                                class="text-center py-12 text-slate-400">
    
                                Tidak ada data alumni ditemukan
    
                            </td>
    
                        </tr>
    
                        @endforelse
    
                    </tbody>
    
                </table>
    
            </div>
    
        </div>
    
    </div>
    
    </x-app-layout>