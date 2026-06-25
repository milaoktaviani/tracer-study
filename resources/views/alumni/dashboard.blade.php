<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-xl text-slate-800 leading-tight tracking-tight flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                </svg>
                {{ __('Dashboard Alumni') }}
            </h2>
        </div>
    </x-slot>

    <div x-data="{ 
            darkMode: localStorage.getItem('alumni-theme') === 'dark',
            mobileSidebarOpen: false 
         }" 
         x-init="$watch('darkMode', val => localStorage.setItem('alumni-theme', val ? 'dark' : 'light'))"
         :style="darkMode ? 'background-color: #0f172a; color: #f1f5f9;' : 'background-color: #f8fafc; color: #334155;'"
         class="min-h-screen py-6 sm:py-10 transition-colors duration-300 relative overflow-x-hidden">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="lg:hidden mb-4 flex justify-end">
                <button @click="mobileSidebarOpen = true" class="flex items-center space-x-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-md shadow-blue-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <span>Menu Navigasi</span>
                </button>
            </div>

            @if(session('success'))
                <div id="notif-alert" class="mb-6 flex items-center p-4 text-white bg-blue-600 rounded-2xl shadow-lg shadow-blue-100 animate-fade-in-out">
                    <div class="p-2 bg-blue-700 rounded-xl mr-3">
                        <svg class="flex-shrink-0 w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold tracking-wide">{{ session('success') }}</span>
                    <button onclick="document.getElementById('notif-alert').remove()" class="ml-auto bg-blue-700 text-white hover:bg-blue-800 rounded-lg p-1.5 inline-flex items-center">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                
                <div x-show="mobileSidebarOpen" 
                     @click="mobileSidebarOpen = false" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden"></div>

                <div :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                     :style="darkMode ? 'background-color: #1e293b; border-color: #334155;' : 'background-color: #ffffff; border-color: #e2e8f0;'"
                     class="fixed inset-y-0 left-0 w-72 p-5 z-50 transform lg:static lg:w-auto lg:inset-auto lg:transform-none lg:col-span-1 shadow-xl lg:rounded-3xl border transition-transform duration-300 ease-in-out flex flex-col justify-between h-full min-h-screen lg:min-h-0">
                    
                    <div>
                        <div class="lg:hidden flex justify-end mb-4">
                            <button @click="mobileSidebarOpen = false" class="p-2 text-slate-400 hover:text-slate-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div :style="darkMode ? 'border-color: #334155;' : 'border-color: #f1f5f9;'" class="flex items-center space-x-3 pb-5 mb-5 border-b">
                            <div class="w-12 h-12 bg-gradient-to-tr from-blue-600 to-sky-500 rounded-xl shadow-md flex items-center justify-center text-white text-base font-black">
                                @php
                                    $words = explode(' ', $alumni->nama);
                                    $initials = count($words) > 1 ? $words[0][0].$words[1][0] : $words[0][0];
                                @endphp
                                {{ strtoupper($initials) }}
                            </div>
                            <div class="overflow-hidden">
                                <h4 :style="darkMode ? 'color: #f8fafc;' : 'color: #1e293b;'" class="text-sm font-black truncate">{{ $alumni->nama }}</h4>
                                <span class="text-[10px] text-blue-600 dark:text-sky-400 font-bold tracking-widest uppercase">ID: {{ $alumni->nis }}</span>
                            </div>
                        </div>

                        <nav class="space-y-1.5">
                            <a href="#" :style="darkMode ? 'background-color: rgba(37, 99, 235, 0.15); color: #60a5fa;' : 'background-color: #eff6ff; color: #2563eb;'"
                               class="flex items-center space-x-3 px-4 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('alumni.profile.edit') }}" 
                               :style="darkMode ? 'color: #94a3b8;' : 'color: #475569;'"
                               class="flex items-center space-x-3 px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-wider hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>Edit Profil</span>
                            </a>

                            <div :style="darkMode ? 'background-color: #334155;' : 'background-color: #e2e8f0;'" class="h-px my-4"></div>

                            <button @click="darkMode = !darkMode" 
                                    :style="darkMode ? 'color: #94a3b8;' : 'color: #475569;'"
                                    class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-all duration-200">
                                <span class="flex items-center">
                                    <svg x-show="!darkMode" class="w-4 h-4 mr-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                                    <svg x-show="darkMode" class="w-4 h-4 mr-3 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                                    Tema Gelap
                                </span>
                                <div :style="darkMode ? 'background-color: #2563eb;' : 'background-color: #cbd5e1;'" class="w-8 h-4 rounded-full relative transition-colors duration-200">
                                    <div :style="darkMode ? 'transform: translateX(16px); background-color: #ffffff;' : 'transform: translateX(0px); background-color: #ffffff;'" class="w-4 h-4 rounded-full shadow absolute top-0 left-0 transition-transform duration-200"></div>
                                </div>
                            </button>

                            <div x-data="{ openLogoutModal: false }" class="pt-2">
                                <button type="button" 
                                        @click="openLogoutModal = true" 
                                        class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/20 transition-all duration-200 text-left">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span>Keluar / Logout</span>
                                </button>
                            
                                <div x-show="openLogoutModal" 
                                     class="fixed inset-0 z-[99] flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto"
                                     x-cloak>
                                    
                                    <div x-show="openLogoutModal" 
                                         @click="openLogoutModal = false"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         x-transition:leave="transition ease-in duration-200"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0"
                                         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
                            
                                    <div x-show="openLogoutModal"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0 scale-95 translateY(20px)"
                                         x-transition:enter-end="opacity-100 scale-100 translateY(0)"
                                         x-transition:leave="transition ease-in duration-200"
                                         x-transition:leave-start="opacity-100 scale-100 translateY(0)"
                                         x-transition:leave-end="opacity-0 scale-95 translateY(20px)"
                                         :style="darkMode ? 'background-color: #1e293b; border-color: #334155;' : 'background-color: #ffffff; border-color: #e2e8f0;'"
                                         class="relative w-full max-w-md p-6 rounded-2xl shadow-2xl border text-center z-10 transition-all duration-300">
                                        
                                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-rose-100 dark:bg-rose-950/40 text-rose-600 mb-4">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                        </div>
                            
                                        <h3 :style="darkMode ? 'color: #f8fafc;' : 'color: #1e293b;'" class="text-base font-black tracking-tight mb-1">Konfirmasi Keluar</h3>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 leading-relaxed mb-6">
                                            Apakah Anda yakin ingin keluar dari sistem? Anda harus memasukkan NIS dan password kembali untuk masuk.
                                        </p>
                            
                                        <div class="flex items-center justify-center gap-3 w-full">
                                            <button type="button" 
                                                    @click="openLogoutModal = false"
                                                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition border border-slate-200 dark:border-slate-700">
                                                Batal
                                            </button>
                            
                                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                                @csrf
                                                <button type="submit" 
                                                        class="w-full bg-rose-600 hover:bg-rose-700 text-white py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-md shadow-rose-100 dark:shadow-none">
                                                    Ya, Keluar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </div>

                    <div :style="darkMode ? 'background-color: rgba(30, 41, 59, 0.5); border-color: #334155;' : 'background-color: #f8fafc; border-color: #f1f5f9;'"
                         class="mt-8 p-4 rounded-2xl border text-left transition-all duration-300">
                        <div class="flex items-center space-x-2 mb-2 text-blue-600 dark:text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10px] font-black uppercase tracking-wider">Tentang Aplikasi</span>
                        </div>
                        <h6 :style="darkMode ? 'color: #e2e8f0;' : 'color: #1e293b;'" class="text-xs font-bold leading-tight">Sistem Tracer Study & Clustering Alumni</h6>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1.5 leading-relaxed font-medium">
                            Web portal ini dirancang khusus untuk mendata sebaran karir alumni serta memproses data angket menggunakan metode <strong class="text-blue-500 font-bold">K-Means Clustering</strong> guna analisis penyerapan industri.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-6">
                    <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-slate-900 shadow-xl rounded-3xl relative overflow-hidden transition-all duration-300">
                        <div class="absolute -right-5 -top-5 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
                        <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-blue-900/40 rounded-full blur-lg"></div>
                        
                        <div class="p-6 sm:p-10 text-white relative z-10">
                            <span class="bg-white/10 backdrop-blur-sm text-blue-200 text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-widest mb-4 inline-block border border-white/10">Alumni Portal</span>
                            <h3 class="text-2xl sm:text-4xl font-black tracking-tight">Selamat Datang, {{ $alumni->nama }}!</h3>
                            @if($kuesioner && $kuesioner->is_selesai)
                                <p class="mt-3 text-blue-100 font-medium sm:text-base text-sm flex items-center">
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 mr-2 animate-ping"></span>
                                    Terima kasih telah berpartisipasi melengkapi data kuesioner Tracer Study Anda.
                                </p>
                            @else
                                <p class="mt-3 text-blue-100 font-medium sm:text-base text-sm flex items-center">
                                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-400 mr-2 animate-pulse"></span>
                                    Senang melihat Anda kembali. Silakan lengkapi data kuesioner Tracer Study Anda.
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                        
                        <div :style="darkMode ? 'background-color: #1e293b; border-color: #334155;' : 'background-color: #ffffff; border-color: #e2e8f0;'"
                             class="md:col-span-1 shadow-md rounded-2xl p-5 border transition-all duration-300">
                            <h5 class="font-extrabold text-xs text-slate-400 uppercase tracking-widest mb-4">Informasi Akun</h5>
                            <div class="space-y-3.5">
                                <div :style="darkMode ? 'background-color: #0f172a; border-color: #334155;' : 'background-color: #f8fafc; border-color: #f1f5f9;'"
                                     class="p-3 rounded-xl border">
                                    <span class="text-[9px] font-bold text-slate-400 block uppercase">Jurusan</span>
                                    <p :style="darkMode ? 'color: #cbd5e1;' : 'color: #334155;'" class="font-bold text-xs mt-0.5 leading-tight">{{ $alumni->jurusan->nama_jurusan }}</p>
                                </div>
                                <div :style="darkMode ? 'background-color: #0f172a; border-color: #334155;' : 'background-color: #f8fafc; border-color: #f1f5f9;'"
                                     class="p-3 rounded-xl border">
                                    <span class="text-[9px] font-bold text-slate-400 block uppercase">Tahun Lulus</span>
                                    <p :style="darkMode ? 'color: #cbd5e1;' : 'color: #334155;'" class="font-bold text-xs mt-0.5">{{ $alumni->tahun_lulus }}</p>
                                </div>
                            </div>
                        </div>

                        <div :style="darkMode ? 'background-color: #1e293b; border-color: #334155;' : 'background-color: #ffffff; border-color: #e2e8f0;'"
                             class="md:col-span-2 shadow-md rounded-2xl p-5 border flex flex-col justify-between transition-all duration-300">
                            <div>
                                <h4 :style="darkMode ? 'color: #f8fafc;' : 'color: #1e293b;'" class="text-base font-black tracking-tight flex items-center mb-2">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Status Pengisian Instrumen
                                </h4>
                                <p class="text-slate-400 text-xs leading-relaxed mb-4">
                                    Data rekap kuesioner Anda murni dimanfaatkan sebagai pondasi statistik pemetaan relevansi kurikulum sekolah.
                                </p>

                                @if($kuesioner && $kuesioner->is_selesai)
                                    <div :style="darkMode ? 'background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3);' : 'background-color: #ecfdf5; border-color: #a7f3d0;'"
                                         class="border rounded-xl p-4 text-center">
                                        <div class="w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center mx-auto mb-2 text-sm shadow-sm">✓</div>
                                        <p class="text-emerald-900 dark:text-emerald-400 font-bold text-sm">Pengisian Berhasil</p>
                                        <p class="text-[11px] text-emerald-600 dark:text-emerald-500 mt-0.5">Klasifikasi alumni sementara Anda: <span class="font-black underline">{{ $kuesioner->status_alumni }}</span>.</p>
                                    </div>
                                @else
                                    <div :style="darkMode ? 'background-color: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3);' : 'background-color: #fffbeb; border-color: #fde68a;'"
                                         class="border rounded-xl p-3 flex items-start space-x-3 mb-4">
                                        <span class="px-2 py-0.5 bg-amber-500 text-white rounded text-xs font-black">!</span>
                                        <div>
                                            <h6 class="font-extrabold text-amber-900 dark:text-amber-400 text-xs">Belum Ada Rekaman Data</h6>
                                            <p class="text-[11px] text-amber-700/90 dark:text-amber-500/80 mt-0.5">Sistem mendeteksi Anda belum mengisi instrumen kuesioner kelulusan.</p>
                                        </div>
                                    </div>

                                    <div :style="darkMode ? 'background-color: #0f172a; border-color: #334155;' : 'background-color: #f8fafc; border-color: #e2e8f0;'"
                                         class="border rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-inner">
                                        <div>
                                            <h5 :style="darkMode ? 'color: #e2e8f0;' : 'color: #334155;'" class="font-bold text-xs sm:text-sm">Kuesioner Tracer Study 2026</h5>
                                            <p class="text-[10px] text-slate-400 mt-0.5">Batas waktu: <span class="text-rose-500 font-semibold">Desember 2026</span></p>
                                        </div>
                                        <a href="{{ route('alumni.kuesioner.index') }}" class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider transition transform active:scale-95 shadow-md shadow-blue-100">
                                            Isi Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div :style="darkMode ? 'background-color: rgba(14, 165, 233, 0.1); border-color: rgba(14, 165, 233, 0.2);' : 'background-color: #f0f9ff; border-color: #bae6fd;'"
                         class="p-3.5 border rounded-xl flex items-start mt-6 w-full">
                        <svg class="h-4 w-4 text-sky-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 2h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-[10px] text-sky-800 dark:text-sky-400 leading-relaxed">
                            <strong class="font-bold">Kerahasiaan Terjamin:</strong> Seluruh instrumen jawaban yang dikirimkan dilindungi enkripsi sistem dan murni digunakan hanya untuk kepentingan analisis statistik pengelompokan alumni sekolah.
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <style>
        .animate-fade-in-out { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</x-app-layout>