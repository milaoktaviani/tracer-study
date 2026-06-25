<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Biodata Alumni') }}
            </h2>
            <div>
                <a href="{{ route('admin.alumni.index', ['page' => request()->get('page', 1)]) }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-600 hover:text-slate-700 transition bg-slate-100 px-4 py-2 rounded-xl shadow-sm">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-100 border border-slate-100 p-8">
                <div class="mb-6">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Form Edit Alumni</h3>
                    <p class="text-slate-500 font-medium mt-1">Perbarui informasi data resmi milik alumni.</p>
                </div>

                <form action="{{ route('admin.alumni.update', $alumni->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="page" value="{{ request()->get('page', 1) }}">

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis', $alumni->nis) }}" 
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500 font-medium @error('nis') border-red-500 @enderror">
                        @error('nis') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $alumni->nama) }}" 
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500 font-medium @error('nama') border-red-500 @enderror">
                        @error('nama') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jurusan</label>
                        <select name="jurusan_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500 font-medium @error('jurusan_id') border-red-500 @enderror">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusan as $j)
                                <option value="{{ $j->id }}" {{ old('jurusan_id', $alumni->jurusan_id) == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jurusan_id') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $alumni->tahun_lulus) }}" 
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500 font-medium @error('tahun_lulus') border-red-500 @enderror">
                        @error('tahun_lulus') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('admin.alumni.index', ['page' => request()->get('page', 1)]) }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-bold rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-md transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>