<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Alumni: {{ $alumni->nama }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="javascript:history.back()" 
                   class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-indigo-600 transition group">
                    <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Alumni
                </a>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden">
                
                <div class="bg-gradient-to-r from-indigo-900 to-indigo-800 p-8">
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-3xl font-black shadow-inner border border-white/20">
                            {{ strtoupper(substr($alumni->nama, 0, 2)) }}
                        </div>
                        <div class="text-white">
                            <span class="text-xs font-black bg-indigo-500/50 text-indigo-200 px-3 py-1 rounded-full uppercase tracking-wider border border-indigo-400/30">Biodata Resmi</span>
                            <h3 class="text-3xl font-black tracking-tight mt-2">{{ $alumni->nama }}</h3>
                            <p class="text-indigo-200 font-semibold mt-0.5">Nomor Induk Siswa: {{ $alumni->nis }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-8 bg-white">
                    
                    <div class="space-y-6">
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest block">Kompetensi Keahlian / Jurusan</label>
                            <p class="text-base font-black text-indigo-700 bg-indigo-50/50 px-5 py-3.5 rounded-2xl border border-indigo-100/40">
                                {{ $alumni->jurusan->nama_jurusan ?? '-' }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest block">Tahun Kelulusan</label>
                            <p class="text-base font-bold text-slate-700 bg-slate-50 px-5 py-3.5 rounded-2xl border border-slate-100/50">
                                {{ $alumni->tahun_lulus }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest block">Tanggal Lahir</label>
                            <p class="text-base font-bold text-slate-700 bg-slate-50 px-5 py-3.5 rounded-2xl border border-slate-100/50">
                                {{ \Carbon\Carbon::parse($alumni->tgl_lahir)->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-6 border-t md:border-t-0 md:border-l border-slate-100 pt-6 md:pt-0 md:pl-8">
                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest block">Nomor WhatsApp / HP</label>
                            <p class="text-base font-bold text-emerald-700 bg-emerald-50/40 px-5 py-3.5 rounded-2xl border border-emerald-100/40 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                {{ $alumni->no_hp }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest block">Alamat Tinggal Sekarang</label>
                            <div class="text-base font-medium text-slate-700 bg-slate-50 px-5 py-3.5 rounded-2xl border border-slate-100/50 min-h-[114px] leading-relaxed">
                                {{ $alumni->alamat }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="px-10 py-5 bg-slate-50 border-t border-slate-100 flex justify-between items-center text-xs font-bold text-slate-400">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Terintegrasi Sistem Database Tracer Study
                    </span>
                    <span>ID Profil: #{{ $alumni->id }}</span>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>