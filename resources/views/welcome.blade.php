<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tracer Study - SMK AL-HADI BANDUNG</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-['Figtree'] bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 min-h-screen text-white">

    <nav class="fixed top-0 left-0 right-0 z-50 w-full bg-blue-950/85 backdrop-blur-md border-b border-white/10 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-5 flex items-center justify-between overflow-hidden">
            
            <div class="flex items-center space-x-2 sm:space-x-4 min-w-0">
                <div class="bg-white p-1 sm:p-1.5 rounded-xl shadow-md flex-shrink-0">
                    <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Al-Hadi" class="h-8 w-auto sm:h-12">
                </div>
                <div class="flex flex-col justify-center text-left min-w-0">
                    <span class="text-white font-black tracking-wider text-xs sm:text-lg uppercase leading-tight truncate">SMK AL-HADI</span>
                    <span class="text-[9px] sm:text-xs text-blue-300 font-bold tracking-[0.15em] uppercase mt-0.5">Bandung</span>
                </div>
            </div>
            
            <div class="flex items-center flex-shrink-0 pl-2">
                @if (Route::has('login'))
                    <div>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-xs sm:text-sm font-bold text-blue-900 bg-white rounded-full hover:bg-blue-50 transition duration-300 shadow-xl">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-3.5 py-2 sm:px-6 sm:py-3 text-[10px] sm:text-sm font-bold text-white border border-white/30 bg-white/5 rounded-full hover:bg-white hover:text-blue-900 transition duration-300 backdrop-blur-sm shadow-sm whitespace-nowrap tracking-wide">
                                Masuk ke Sistem
                            </a>
                        @endauth
                    </div>
                @endif
            </div>

        </div>
    </nav>
    <div class="relative w-full pt-24 md:pt-28">
        
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 opacity-20 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-24 w-80 h-80 bg-indigo-500 rounded-full blur-3xl"></div>
        </div>

        <main class="relative z-10 flex flex-col items-center justify-center px-6 mt-6 md:mt-12 mx-auto max-w-7xl text-center">
            <div class="inline-flex items-center px-4 py-2 mb-6 text-xs font-bold tracking-[0.2em] text-blue-200 uppercase bg-blue-950/50 rounded-full border border-blue-400/30 backdrop-blur-md">
                Official Tracer Study System
            </div>
            
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-6xl lg:text-7xl leading-tight">
                Pantau Jejak Alumni <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-indigo-200">SMK AL-HADI BANDUNG</span>
            </h1>
            
            <p class="max-w-2xl mt-8 text-base sm:text-lg text-blue-100/80 leading-relaxed">
                Sistem informasi penelusuran lulusan untuk memetakan perkembangan karir alumni. 
                Data Anda sangat berharga bagi peningkatan mutu pendidikan di sekolah kami.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 mt-12 w-full sm:w-auto justify-center px-6 sm:px-0">
                <a href="{{ route('login') }}" class="px-10 py-4 text-sm sm:text-base font-black text-blue-900 bg-white rounded-2xl shadow-[0_20px_50px_rgba(255,255,255,0.2)] hover:scale-105 transition transform duration-300 uppercase tracking-widest text-center">
                    Mulai Sekarang
                </a>
                <a href="#about" class="px-10 py-4 text-sm sm:text-base font-bold text-white border-2 border-white/20 rounded-2xl hover:bg-white/10 transition duration-300 backdrop-blur-sm text-center">
                    Tentang Sistem
                </a>
            </div>

            <div class="grid grid-cols-2 gap-8 mt-24 sm:grid-cols-4 border-t border-white/10 pt-12 w-full max-w-4xl">
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-white">2026</p>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-blue-300 mt-1">Edisi Tahun</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-white italic">K-Means</p>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-blue-300 mt-1">Algoritma</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-white">Clustering</p>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-blue-300 mt-1">Metode Data</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-white">SMK</p>
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-widest text-blue-300 mt-1">Al-Hadi</p>
                </div>
            </div>
        </main>

        <section id="about" class="relative z-10 px-6 py-20 mx-auto max-w-7xl lg:px-12 mt-12">
            <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-[2rem] sm:rounded-[3rem] p-6 sm:p-16 shadow-2xl">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="text-left">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Apa itu Tracer Study?</h2>
                        <p class="mt-4 text-blue-100/70 leading-relaxed text-sm sm:text-base">
                            Sistem ini dirancang khusus untuk SMK AL-HADI BANDUNG guna melacak jejak alumni setelah lulus. Melalui sistem ini, sekolah dapat memetakan apakah alumni sudah bekerja, melanjutkan studi, atau berwirausaha.
                        </p>
                        <div class="mt-6 space-y-3">
                            <div class="flex items-start space-x-3">
                                <div class="bg-blue-500/20 px-2 py-0.5 rounded text-blue-300 text-sm">✓</div>
                                <p class="text-blue-100/90 text-sm font-medium">Pemetaan keterserapan lulusan di dunia kerja.</p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="bg-blue-500/20 px-2 py-0.5 rounded text-blue-300 text-sm">✓</div>
                                <p class="text-blue-100/90 text-sm font-medium">Analisis data menggunakan metode clustering K-Means.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-tr from-blue-600/20 to-indigo-600/20 rounded-[1.5rem] p-6 border border-white/10 text-left">
                        <h3 class="text-lg font-bold text-white mb-3 italic">Fokus Skripsi:</h3>
                        <p class="text-xs sm:text-sm text-blue-200 leading-relaxed">
                            Sistem ini mengimplementasikan algoritma <strong>K-Means Clustering</strong> untuk mengelompokkan data alumni secara otomatis. Hasil pengelompokan ini membantu Admin dalam mengambil keputusan strategis untuk peningkatan mutu kurikulum sekolah agar lebih sesuai dengan kebutuhan industri saat ini.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="relative z-10 bg-blue-950/60 backdrop-blur-md border-t border-white/10 pt-16 pb-8 mt-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 text-left">
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK" class="h-12 w-auto">
                            <div class="border-l border-white/20 pl-4">
                                <span class="block text-white font-black leading-none text-base">SMK AL-HADI</span>
                                <span class="block text-blue-400 font-bold text-[9px] tracking-[0.2em] uppercase mt-1">Bandung</span>
                            </div>
                        </div>
                        <p class="text-blue-200/60 text-xs sm:text-sm leading-relaxed max-w-xs">
                            Mewujudkan lulusan yang kompeten, berkarakter, dan siap bersaing di dunia industri global.
                        </p>
                    </div>
        
                    <div class="space-y-4">
                        <h4 class="text-white font-bold uppercase tracking-widest text-xs border-b border-white/10 pb-2 inline-block">Lokasi & Kontak</h4>
                        <ul class="space-y-3 text-xs sm:text-sm">
                            <li class="flex items-start space-x-3 text-blue-200/60">
                                <span class="text-blue-400 mt-0.5">📍</span>
                                <span>Jl. AH. Nasution No.25, Sukamiskin, Kec. Mandalajati, Kota Bandung, Jawa Barat 40293</span>
                            </li>
                            <li class="flex items-center space-x-3 text-blue-200/60">
                                <span class="text-blue-400">📞</span>
                                <span>02263721574</span>
                            </li>
                        </ul>
                    </div>
        
                    <div class="space-y-4">
                        <h4 class="text-white font-bold uppercase tracking-widest text-xs border-b border-white/10 pb-2 inline-block">Media Sosial</h4>
                        <div class="flex flex-col space-y-3">
                            <a href="https://www.instagram.com/alhadimedia.sch/" target="_blank" class="flex items-center space-x-3 group text-blue-200/60 hover:text-white transition-colors">
                                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-pink-600 transition-all duration-300 shadow-lg">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-medium">alhadimedia.sch</span>
                            </a>
                        </div>
                    </div>
                </div>
        
                <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 text-center md:text-left">
                    <p class="text-[11px] text-blue-200/30">
                        &copy; 2026 Tracer Study SMK AL-HADI BANDUNG. All rights reserved.
                    </p>
                    <div class="flex space-x-6 text-[9px] font-bold uppercase tracking-[0.2em] text-blue-200/20">
                        <span>Sistem Informasi Alumni</span>
                        <span class="text-blue-500/50">•</span>
                        <span>Versi 1.0</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>