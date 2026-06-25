<x-app-layout>
    <div class="min-h-screen bg-slate-100 py-6 md:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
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
                            Database Profil Alumni
                        </h2>

                        <p class="text-sm text-blue-100 mt-2 max-w-2xl">
                            Kelola biodata resmi alumni yang terintegrasi dengan data jurusan dan tahun kelulusan.
                        </p>
                    </div>

                    <a href="{{ route('admin.alumni.create') }}"
                       class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-blue-700 hover:bg-blue-50 text-sm font-black shadow-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Alumni
                    </a>
                </div>
            </div>

            <!-- SEARCH -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 md:p-5 mb-6">
                <form action="{{ route('admin.alumni.index') }}" method="GET"
                      class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between">

                    <div class="relative w-full md:max-w-md">
                        <input type="text"
                               name="search"
                               placeholder="Cari nama alumni atau NIS..."
                               value="{{ request('search') }}"
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:border-blue-500 focus:ring-blue-500 font-medium">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 md:flex-none px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black rounded-2xl shadow-sm transition">
                            Cari
                        </button>

                        @if(request('search'))
                            <a href="{{ route('admin.alumni.index') }}"
                               class="flex-1 md:flex-none px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-black rounded-2xl shadow-sm transition text-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if(session('success'))
                <div id="crud-alert" class="mb-6 flex items-center p-4 text-white bg-emerald-500 rounded-2xl shadow-md">
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                    <button onclick="document.getElementById('crud-alert').remove()"
                            class="ml-auto bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <!-- MOBILE CARD LIST -->
            <div class="space-y-4 lg:hidden">
                @forelse($alumni as $key => $item)
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-black text-blue-600 mb-1">
                                    #{{ $alumni->firstItem() + $key }}
                                </p>
                                <h3 class="font-black text-slate-900 text-base leading-snug">
                                    {{ $item->nama }}
                                </h3>
                                <p class="text-xs text-slate-400 font-bold mt-1">
                                    NIS: {{ $item->nis }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-xl bg-blue-50 text-blue-700 text-xs font-black">
                                {{ $item->tahun_lulus }}
                            </span>
                        </div>

                        <div class="mt-4 p-3 rounded-2xl bg-slate-50">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">
                                Jurusan
                            </p>
                            <p class="font-bold text-slate-800">
                                {{ $item->jurusan->nama_jurusan ?? '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-3 gap-2 mt-4">
                            <a href="{{ route('admin.alumni.show', $item->id) }}"
                               class="text-center px-3 py-2 bg-blue-50 text-blue-700 font-black rounded-xl text-xs">
                                Detail
                            </a>

                            <a href="{{ route('admin.alumni.edit', [$item->id, 'page' => $alumni->currentPage()]) }}"
                               class="text-center px-3 py-2 bg-amber-50 text-amber-700 font-black rounded-xl text-xs">
                                Edit
                            </a>

                            <form action="{{ route('admin.alumni.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus biodata alumni ini dari sistem?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full px-3 py-2 bg-rose-600 text-white font-black rounded-xl text-xs">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 text-center text-slate-400 font-bold">
                        Data alumni tidak ditemukan.
                    </div>
                @endforelse

                <div class="pt-2">
                    {{ $alumni->appends(['search' => request('search')])->links() }}
                </div>
            </div>

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-white uppercase bg-gradient-to-r from-[#0B1B3A] via-[#102A56] to-[#1E40AF] font-black tracking-wider">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">NIS</th>
                                <th class="px-6 py-4">Nama Alumni</th>
                                <th class="px-6 py-4">Jurusan</th>
                                <th class="px-6 py-4 text-center">Tahun Lulus</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($alumni as $key => $item)
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="px-6 py-4 font-bold text-slate-700">
                                        {{ $alumni->firstItem() + $key }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-slate-600">
                                        {{ $item->nis }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-black text-slate-900 text-base block">
                                            {{ $item->nama }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-slate-600">
                                        {{ $item->jurusan->nama_jurusan ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex px-3 py-1 rounded-xl bg-blue-50 text-blue-700 text-xs font-black">
                                            {{ $item->tahun_lulus }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.alumni.show', $item->id) }}"
                                               class="inline-flex items-center px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-black rounded-xl transition text-xs">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.alumni.edit', [$item->id, 'page' => $alumni->currentPage()]) }}"
                                               class="inline-flex items-center px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 font-black rounded-xl transition text-xs">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.alumni.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus biodata alumni ini dari sistem?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-2 bg-rose-600 hover:bg-rose-700 text-white font-black rounded-xl transition text-xs shadow-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium italic bg-slate-50/50">
                                        Data alumni tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    {{ $alumni->appends(['search' => request('search')])->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>