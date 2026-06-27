<x-app-layout>
    <div class="min-h-screen bg-slate-100 py-6 md:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-[#0B1B3A] via-[#102A56] to-[#1E40AF] rounded-3xl p-5 md:p-7 shadow-xl shadow-blue-950/10 mb-6 text-white">
                <a href="{{ route('alumni.dashboard') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-sm font-bold transition mb-4">
                    ← Kembali
                </a>

                <p class="text-xs font-black uppercase tracking-widest text-sky-200 mb-2">
                    Profil Alumni
                </p>

                <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                    Edit Profil & Keamanan
                </h2>

                <p class="text-sm text-blue-100 mt-2">
                    Perbarui tanggal lahir, kontak, alamat domisili, dan password akun alumni.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-5 bg-rose-50 border border-rose-200 text-rose-700 rounded-3xl shadow-sm">
                    <h3 class="text-sm font-black mb-2">Terjadi kesalahan input:</h3>
                    <ul class="text-sm list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('alumni.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- IDENTITAS -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 md:p-6">
                    <h3 class="text-sm font-black text-slate-900 mb-1">
                        Identitas Ijazah
                    </h3>
                    <p class="text-xs text-slate-400 mb-5">
                        Data ini berasal dari sekolah dan tidak dapat diubah oleh alumni.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Nama Lengkap</p>
                            <p class="font-black text-slate-900 mt-1">{{ $alumni->nama }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">NIS</p>
                            <p class="font-black text-slate-900 mt-1">{{ $alumni->nis }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Jurusan</p>
                            <p class="font-black text-slate-900 mt-1">{{ $alumni->jurusan->nama_jurusan }}</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Tahun Lulus</p>
                            <p class="font-black text-slate-900 mt-1">{{ $alumni->tahun_lulus }}</p>
                        </div>
                    </div>
                </div>

                <!-- DATA PROFIL -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 md:p-6">
                    <h3 class="text-sm font-black text-slate-900 mb-1">
                        Informasi Profil
                    </h3>
                    <p class="text-xs text-slate-400 mb-5">
                        Lengkapi data berikut agar informasi alumni lebih akurat.
                    </p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Tanggal Lahir
                            </label>
                            <input type="date"
                                   name="tgl_lahir"
                                   value="{{ old('tgl_lahir', $alumni->tgl_lahir) }}"
                                   class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 @error('tgl_lahir') border-red-500 @enderror">
                            <p class="text-[11px] text-slate-400 mt-2">
                                Jika tanggal lahir masih default, silakan ubah sesuai tanggal lahir asli.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Nomor Handphone/WhatsApp
                            </label>
                            <input type="text"
                                   name="no_hp"
                                   value="{{ old('no_hp', $alumni->no_hp) }}"
                                   class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 @error('no_hp') border-red-500 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Alamat Domisili Saat Ini
                            </label>
                            <textarea name="alamat"
                                      rows="4"
                                      class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 @error('alamat') border-red-500 @enderror">{{ old('alamat', $alumni->alamat) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="bg-white rounded-3xl border border-rose-200 shadow-sm p-5 md:p-6">
                    <h3 class="text-sm font-black text-rose-700 mb-1">
                        Ganti Password
                    </h3>
                    <p class="text-xs text-slate-400 mb-5">
                        Kosongkan bagian ini kalau tidak ingin mengganti password.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Password Baru
                            </label>
                            <input type="password"
                                   name="password"
                                   placeholder="Isi hanya jika ingin ganti"
                                   class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-rose-500 focus:ring-rose-500 @error('password') border-red-500 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   placeholder="Ulangi password baru"
                                   class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-rose-500 focus:ring-rose-500">
                        </div>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5">
                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('alumni.dashboard') }}"
                           class="w-full sm:w-auto text-center bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-2xl font-black text-sm transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-2xl font-black text-sm shadow-lg transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>