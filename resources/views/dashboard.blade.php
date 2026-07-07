<x-app-layout>
    <div x-data="{ 
            darkMode: localStorage.getItem('dark') === 'true',
            sidebarOpen: false,
            toggle() {
                this.darkMode = !this.darkMode;
                localStorage.setItem('dark', this.darkMode);

                if (this.darkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }

                window.dispatchEvent(new CustomEvent('theme-changed', { 
                    detail: { isDark: this.darkMode } 
                }));
            }
         }"
         x-init="
            if (darkMode) { document.documentElement.classList.add('dark'); } 
            else { document.documentElement.classList.remove('dark'); }
         "
         class="flex min-h-screen bg-slate-100 dark:bg-slate-950 transition-colors duration-300">

        <!-- SIDEBAR -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
class="fixed md:static inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#0B1B3A] via-[#102A56] to-[#081326] text-white flex flex-col justify-between border-r border-blue-900/40 shadow-2xl transition-transform duration-300">

<div class="p-5">
 <div class="flex items-center justify-between mb-8">
     <div class="flex items-center gap-3">
         <div class="h-12 w-12 rounded-2xl bg-white/95 flex items-center justify-center shadow-lg">
             <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK" class="h-9 w-auto">
         </div>
         <div>
             <h1 class="text-sm font-black tracking-wider">TRACER STUDY</h1>
             <p class="text-[10px] font-bold text-sky-300 tracking-widest">SMK AL-HADI</p>
         </div>
     </div>

     <button @click="sidebarOpen = false" class="md:hidden text-blue-100 hover:text-white">
         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M6 18L18 6M6 6l12 12"/>
         </svg>
     </button>
 </div>

 <nav class="space-y-2">
     <a href="{{ route('admin.dashboard') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition
        {{ request()->routeIs('admin.dashboard') 
             ? 'bg-white text-blue-700 shadow-lg shadow-blue-950/20' 
             : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/>
         </svg>
         Dashboard
     </a>

     <a href="{{ route('admin.alumni.index') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition
        {{ request()->routeIs('admin.alumni.*') 
             ? 'bg-white text-blue-700 shadow-lg shadow-blue-950/20' 
             : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 100-8 4 4 0 000 8z"/>
         </svg>
         Data Alumni
     </a>

     <a href="{{ route('admin.kuesioner.index') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition
        {{ request()->routeIs('admin.kuesioner.*') 
             ? 'bg-white text-blue-700 shadow-lg shadow-blue-950/20' 
             : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M9 5h6M9 12h6m-6 4h3M5 5h.01M5 12h.01M5 16h.01M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z"/>
         </svg>
         Hasil Kuesioner
     </a>

    {{-- <a href="{{ route('admin.master-kuesioner.create') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition
        {{ request()->routeIs('admin.master-kuesioner.*') 
             ? 'bg-white text-blue-700 shadow-lg shadow-blue-950/20' 
             : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M12 6v6l4 2M5 4h14v16H5z"/>
         </svg>
         Master Kuesioner
     </a>--}}
 </nav>
</div>

<div class="p-5 border-t border-white/10 space-y-3">
 <div class="flex items-center justify-between bg-white/10 px-4 py-3 rounded-2xl backdrop-blur">
     <span class="text-xs font-black text-blue-100">MODE GELAP</span>
     <button @click="toggle()" type="button"
             class="w-11 h-6 rounded-full p-0.5 transition"
             :class="darkMode ? 'bg-sky-400' : 'bg-blue-950/70'">
         <div class="w-5 h-5 bg-white rounded-full shadow transition"
              :style="darkMode ? 'transform: translateX(20px)' : 'transform: translateX(0)'"></div>
     </button>
 </div>

 <form method="POST" action="{{ route('logout') }}">
     @csrf
     <button type="submit"
             class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl font-black text-xs text-red-200 hover:bg-red-500/15 hover:text-white transition">
         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                   d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
         </svg>
         KELUAR / LOGOUT
     </button>
 </form>
</div>
</aside>

        <!-- OVERLAY HP -->
        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-slate-950/50 z-40 md:hidden"
             x-transition></div>

        <!-- MAIN -->
        <main class="flex-1 w-full p-5 md:p-8 lg:p-10 overflow-y-auto">

            <!-- HEADER -->
            <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest mb-2">
                            Dashboard Admin
                        </p>
                        <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                            Halo, Admin Tracer 👋
                        </h2>
                        <p class="text-sm md:text-base text-slate-500 dark:text-slate-400 font-medium mt-2">
                            Ringkasan data alumni, responden, dan status penyerapan tracer study SMK Al-Hadi Bandung.
                        </p>
                    </div>

                    <button @click="sidebarOpen = true"
                            class="md:hidden p-3 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow">
                        <svg class="w-6 h-6 text-slate-700 dark:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <div class="bg-white dark:bg-slate-900 px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</p>
                    <p class="text-sm font-black text-blue-600 dark:text-blue-400">
                        {{ now()->format('l, d F Y') }}
                    </p>
                </div>
            </header>

            <!-- KPI CARDS -->
            @php
                $persentase = $totalAlumni > 0 ? round(($totalResponden / $totalAlumni) * 100) : 0;
                $belumMengisi = max($totalAlumni - $totalResponden, 0);
                $totalStatus = $statusBekerja + $statusWirausaha + $statusStudi + $statusBelumKerja;
            @endphp

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Alumni</p>
                            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-3">{{ $totalAlumni }}</h3>
                            <p class="text-xs font-bold text-slate-400 mt-1">Siswa terdaftar</p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Responden</p>
                            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-3">{{ $totalResponden }}</h3>
                            <p class="text-xs font-bold text-slate-400 mt-1">Sudah mengisi</p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-sky-100 dark:bg-sky-950 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 12l2 2 4-4M7 4h10a2 2 0 012 2v14H5V6a2 2 0 012-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Belum Mengisi</p>
                            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-3">{{ $belumMengisi }}</h3>
                            <p class="text-xs font-bold text-slate-400 mt-1">Siswa tersisa</p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M12 8v4l3 3M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Partisipasi</p>
                            <h3 class="text-4xl font-black text-slate-900 dark:text-white mt-3">{{ $persentase }}%</h3>
                            <p class="text-xs font-bold text-slate-400 mt-1">Target terpenuhi</p>
                        </div>
                        <div class="h-12 w-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M11 3h2v18h-2zM4 13h2v8H4zM18 8h2v13h-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CONTENT GRID -->
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <!-- PROGRESS -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-lg font-black text-slate-900 dark:text-white">Target Partisipasi</h4>
                            <p class="text-sm text-slate-400 font-semibold">Perbandingan alumni dan responden</p>
                        </div>
                    </div>

                    <div class="flex justify-center my-6">
                        <div class="relative w-48 h-48 rounded-full flex items-center justify-center"
                             style="background: conic-gradient(#2563eb {{ $persentase * 3.6 }}deg, #e2e8f0 0deg)">
                            <div class="w-36 h-36 rounded-full bg-white dark:bg-slate-900 flex flex-col items-center justify-center">
                                <span class="text-4xl font-black text-slate-900 dark:text-white">{{ $persentase }}%</span>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Terpenuhi</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm font-bold">
                            <span class="text-slate-500 dark:text-slate-400">Sudah mengisi</span>
                            <span class="text-slate-900 dark:text-white">{{ $totalResponden }} siswa</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold">
                            <span class="text-slate-500 dark:text-slate-400">Belum mengisi</span>
                            <span class="text-slate-900 dark:text-white">{{ $belumMengisi }} siswa</span>
                        </div>
                    </div>
                </div>

                <!-- CHART -->
                <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                        <div>
                            <h4 class="text-lg font-black text-slate-900 dark:text-white">Status Alumni</h4>
                            <p class="text-sm text-slate-400 font-semibold">Total isian status: {{ $totalStatus }} siswa</p>
                        </div>
                    </div>

                    <div id="statusAlumniChart" class="w-full"></div>
                </div>
            </section>

            <!-- QUICK ACTION + RINGKASAN -->
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-6">

                <div class="xl:col-span-1 bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <h4 class="text-lg font-black text-slate-900 dark:text-white mb-1">Aksi Cepat</h4>
                    <p class="text-sm text-slate-400 font-semibold mb-5">Akses cepat ke fitur yang sering digunakan admin</p>

                    <div class="space-y-3">
                        <a href="{{ route('admin.alumni.index') }}"
                           class="block w-full px-4 py-3 rounded-2xl bg-blue-600 text-white font-black text-sm hover:bg-blue-700 transition">
                            Kelola Data Alumni
                        </a>

                        <a href="{{ route('admin.kuesioner.index') }}"
                           class="block w-full px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-white font-black text-sm hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            Lihat Hasil Kuesioner
                        </a>

                        {{-- <a href="{{ route('admin.master-kuesioner.create') }}"
                           class="block w-full px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-white font-black text-sm hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            Atur Master Kuesioner
                        </a>--}}
                    </div>
                </div>

                <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                    <h4 class="text-lg font-black text-slate-900 dark:text-white mb-1">Ringkasan Sistem</h4>
                    <p class="text-sm text-slate-400 font-semibold mb-5">Data utama tracer study yang sedang berjalan.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Bekerja</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-2">{{ $statusBekerja }} siswa</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Wirausaha</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-2">{{ $statusWirausaha }} siswa</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Melanjutkan Studi</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-2">{{ $statusStudi }} siswa</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Belum Bekerja</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-2">{{ $statusBelumKerja }} siswa</p>
                        </div>
                    </div>
                </div>

            </section>
            <section class="mt-6">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
            
                    <h4 class="text-lg font-black text-slate-900 dark:text-white mb-1">
                        Data Alumni Berdasarkan Tahun Lulus
                    </h4>
            
                    <p class="text-sm text-slate-400 font-semibold mb-5">
                        Informasi jumlah alumni berdasarkan tahun kelulusan.
                    </p>
            
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Tahun Lulus</th>
                                    <th class="text-left py-3">Jumlah Alumni</th>
                                    <th class="text-left py-3">Detail</th>
                                </tr>
                            </thead>
            
                            <tbody>
                                @foreach($tahunLulus as $tahun)
                                <tr class="border-b">
                                    <td class="py-3">{{ $tahun->tahun_lulus }}</td>
                                    <td class="py-3">{{ $tahun->total }}</td>
                                    <td>
                                        <a href="{{ route('admin.alumni.tahun', $tahun->tahun_lulus) }}"
                                           class="text-blue-600 font-bold">
                                           Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            
                </div>
            </section>
        </main>
    </div>

    <!-- APEXCHARTS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        let chart;

        document.addEventListener("DOMContentLoaded", function () {
            const dataBekerja = {{ $statusBekerja }};
            const dataWirausaha = {{ $statusWirausaha }};
            const dataStudi = {{ $statusStudi }};
            const dataBelumKerja = {{ $statusBelumKerja }};
            const isDarkInit = localStorage.getItem('dark') === 'true';

            const options = {
                chart: {
                    type: 'donut',
                    height: 340,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false }
                },
                series: [dataBekerja, dataWirausaha, dataStudi, dataBelumKerja],
                labels: ['Bekerja', 'Wirausaha', 'Melanjutkan Studi', 'Belum Bekerja'],
                colors: ['#2563eb', '#0ea5e9', '#64748b', '#cbd5e1'],
                stroke: {
                    show: true,
                    width: 4,
                    colors: [isDarkInit ? '#0f172a' : '#ffffff']
                },
                legend: {
                    position: 'bottom',
                    fontSize: '13px',
                    fontWeight: 700,
                    labels: {
                        colors: isDarkInit ? '#cbd5e1' : '#475569'
                    },
                    markers: {
                        radius: 12
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function (val, opts) {
                        return opts.w.config.series[opts.seriesIndex];
                    },
                    style: {
                        fontSize: '12px',
                        fontWeight: '800',
                        colors: ['#ffffff', '#ffffff', '#ffffff', '#0f172a']
                    },
                    dropShadow: { enabled: false }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + ' siswa';
                        }
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '72%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '13px',
                                    fontWeight: 800,
                                    color: isDarkInit ? '#94a3b8' : '#64748b',
                                    offsetY: -4
                                },
                                value: {
                                    show: true,
                                    fontSize: '26px',
                                    fontWeight: 900,
                                    color: isDarkInit ? '#f8fafc' : '#0f172a',
                                    offsetY: 8,
                                    formatter: function (val) {
                                        return val + ' siswa';
                                    }
                                },
                                total: {
                                    show: true,
                                    label: 'Total Isian',
                                    color: isDarkInit ? '#94a3b8' : '#64748b',
                                    fontSize: '13px',
                                    fontWeight: 800,
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0) + ' siswa';
                                    }
                                }
                            }
                        }
                    }
                }
            };

            chart = new ApexCharts(document.querySelector("#statusAlumniChart"), options);
            chart.render();

            window.addEventListener('theme-changed', function (e) {
                const isDark = e.detail.isDark;

                chart.updateOptions({
                    stroke: {
                        colors: [isDark ? '#0f172a' : '#ffffff']
                    },
                    legend: {
                        labels: {
                            colors: isDark ? '#cbd5e1' : '#475569'
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                labels: {
                                    name: {
                                        color: isDark ? '#94a3b8' : '#64748b'
                                    },
                                    value: {
                                        color: isDark ? '#f8fafc' : '#0f172a'
                                    },
                                    total: {
                                        color: isDark ? '#94a3b8' : '#64748b'
                                    }
                                }
                            }
                        }
                    }
                });
            });
        });
    </script>
</x-app-layout>