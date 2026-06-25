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
                    Tracer Study Alumni
                </p>

                <h2 class="text-2xl md:text-3xl font-black tracking-tight">
                    Form Pengisian Kuesioner
                </h2>

                <p class="text-sm text-blue-100 mt-2">
                    Lengkapi data status setelah lulus untuk kebutuhan tracer study sekolah.
                </p>
            </div>

            @if($kuesioner && $kuesioner->is_selesai)
                <div class="bg-white rounded-3xl border border-emerald-200 shadow-sm p-6">
                    <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-5">
                        <p class="font-black text-emerald-700 text-lg">Terima Kasih!</p>
                        <p class="text-sm text-emerald-600 mt-1">
                            Anda telah mengisi kuesioner dengan status:
                            <strong class="uppercase">{{ $kuesioner->status_alumni }}</strong>.
                        </p>
                    </div>

                    <a href="{{ route('alumni.dashboard') }}"
                       class="mt-5 block text-center px-5 py-3 rounded-2xl bg-blue-600 text-white font-black text-sm">
                        Kembali ke Dashboard
                    </a>
                </div>
            @else

                <form action="{{ route('alumni.kuesioner.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- IDENTITAS -->
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 md:p-6">
                        <h3 class="text-sm font-black text-slate-900 mb-4">
                            Identitas Alumni
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap</p>
                                <p class="font-bold text-slate-800 mt-1">{{ $alumni->nama }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">NIS / Username</p>
                                <p class="font-bold text-slate-800 mt-1">{{ $alumni->nis }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Jurusan</p>
                                <p class="font-bold text-slate-800 mt-1">{{ $alumni->jurusan->nama_jurusan }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tahun Lulus</p>
                                <p class="font-bold text-slate-800 mt-1">{{ $alumni->tahun_lulus }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- STATUS -->
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 md:p-6">
                        <label class="block text-sm font-black text-slate-900 mb-3">
                            Tentukan Status Anda Setelah Lulus
                        </label>

                        <select id="status_alumni"
                                name="status_alumni"
                                onchange="toggleDetailForm()"
                                class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-bold focus:border-blue-500 focus:ring-blue-500"
                                required>
                            <option value="">-- Pilih status --</option>
                            <option value="Bekerja" {{ old('status_alumni') == 'Bekerja' ? 'selected' : '' }}>Bekerja</option>
                            <option value="Wirausaha" {{ old('status_alumni') == 'Wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                            <option value="Studi" {{ old('status_alumni') == 'Studi' ? 'selected' : '' }}>Melanjutkan Studi</option>
                            <option value="Belum Bekerja" {{ old('status_alumni') == 'Belum Bekerja' ? 'selected' : '' }}>Belum Bekerja</option>
                        </select>

                        @error('status_alumni')
                            <span class="text-red-500 text-sm mt-2 block font-bold">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- DETAIL FORMS -->
                    <div id="form_details" class="space-y-6">

                        <!-- BEKERJA -->
                        <div id="form_Bekerja" class="status-form hidden animate-fade-in bg-white rounded-3xl border border-blue-200 shadow-sm p-5 md:p-6">
                            <h4 class="font-black text-blue-700 mb-4">Detail Informasi Pekerjaan</h4>

                            <div class="space-y-4">
                                <input type="text" name="b_nama_perusahaan" value="{{ old('b_nama_perusahaan') }}" placeholder="Nama Perusahaan / Instansi"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 @error('b_nama_perusahaan') border-red-500 @enderror">
                                @error('b_nama_perusahaan') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror

                                <input type="text" name="b_jabatan" value="{{ old('b_jabatan') }}" placeholder="Jabatan Anda"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 @error('b_jabatan') border-red-500 @enderror">
                                @error('b_jabatan') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror

                                <div>
                                    <label class="text-sm font-bold text-slate-700">Masa Tunggu Mendapatkan Kerja</label>
                                    <select name="b_masa_tunggu" class="mt-2 w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500">
                                        <option value="<= 3_bulan" {{ old('b_masa_tunggu') == '<= 3_bulan' ? 'selected' : '' }}>≤ 3 Bulan</option>
                                        <option value="3-6_bulan" {{ old('b_masa_tunggu') == '3-6_bulan' ? 'selected' : '' }}>3 - 6 Bulan</option>
                                        <option value="> 6_bulan" {{ old('b_masa_tunggu') == '> 6_bulan' ? 'selected' : '' }}>&gt; 6 Bulan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-slate-700">Kesesuaian dengan Jurusan</label>
                                    <select name="b_kesesuaian" class="mt-2 w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-blue-500 focus:ring-blue-500">
                                        <option value="Sesuai" {{ old('b_kesesuaian') == 'Sesuai' ? 'selected' : '' }}>Sesuai</option>
                                        <option value="Tidak Sesuai" {{ old('b_kesesuaian') == 'Tidak Sesuai' ? 'selected' : '' }}>Tidak Sesuai</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- WIRAUSAHA -->
                        <div id="form_Wirausaha" class="status-form hidden animate-fade-in bg-white rounded-3xl border border-emerald-200 shadow-sm p-5 md:p-6">
                            <h4 class="font-black text-emerald-700 mb-4">Detail Informasi Wirausaha</h4>

                            <div class="space-y-4">
                                <input type="text" name="w_nama_usaha" value="{{ old('w_nama_usaha') }}" placeholder="Nama Usaha"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-emerald-500 focus:ring-emerald-500">

                                <input type="text" name="w_jenis_usaha" value="{{ old('w_jenis_usaha') }}" placeholder="Jenis Usaha / Bidang Bisnis"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-emerald-500 focus:ring-emerald-500">

                                <input type="number" name="w_penghasilan" value="{{ old('w_penghasilan') }}" placeholder="Rata-rata Pendapatan per Bulan"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-emerald-500 focus:ring-emerald-500">

                                <div>
                                    <label class="text-sm font-bold text-slate-700">Masa Tunggu Mulai Berwirausaha</label>
                                    <select name="w_masa_tunggu" class="mt-2 w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-emerald-500 focus:ring-emerald-500">
                                        <option value="<= 3_bulan" {{ old('w_masa_tunggu') == '<= 3_bulan' ? 'selected' : '' }}>≤ 3 Bulan</option>
                                        <option value="3-6_bulan" {{ old('w_masa_tunggu') == '3-6_bulan' ? 'selected' : '' }}>3 - 6 Bulan</option>
                                        <option value="> 6_bulan" {{ old('w_masa_tunggu') == '> 6_bulan' ? 'selected' : '' }}>&gt; 6 Bulan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-slate-700">Kesesuaian Usaha dengan Jurusan</label>
                                    <select name="w_kesesuaian" class="mt-2 w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-emerald-500 focus:ring-emerald-500">
                                        <option value="Sesuai" {{ old('w_kesesuaian') == 'Sesuai' ? 'selected' : '' }}>Sesuai</option>
                                        <option value="Tidak Sesuai" {{ old('w_kesesuaian') == 'Tidak Sesuai' ? 'selected' : '' }}>Tidak Sesuai</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- STUDI -->
                        <div id="form_Studi" class="status-form hidden animate-fade-in bg-white rounded-3xl border border-purple-200 shadow-sm p-5 md:p-6">
                            <h4 class="font-black text-purple-700 mb-4">Detail Informasi Studi Lanjut</h4>

                            <div class="space-y-4">
                                <input type="text" name="s_nama_univ" value="{{ old('s_nama_univ') }}" placeholder="Nama Universitas / Perguruan Tinggi"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:ring-purple-500">

                                <input type="text" name="s_prodi" value="{{ old('s_prodi') }}" placeholder="Program Studi yang Diambil"
                                       class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:ring-purple-500">

                                <select name="s_jenjang" class="w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-purple-500 focus:ring-purple-500">
                                    <option value="D3" {{ old('s_jenjang') == 'D3' ? 'selected' : '' }}>D3</option>
                                    <option value="D4" {{ old('s_jenjang') == 'D4' ? 'selected' : '' }}>D4</option>
                                    <option value="S1" {{ old('s_jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                                </select>
                            </div>
                        </div>

                        <!-- BELUM BEKERJA -->
                        <div id="form_Belum_Bekerja" class="status-form hidden animate-fade-in bg-white rounded-3xl border border-rose-200 shadow-sm p-5 md:p-6">
                            <h4 class="font-black text-rose-700 mb-4">Keterangan Belum Bekerja</h4>

                            <textarea name="bk_penghambat"
                                      placeholder="Sebutkan kendala atau alasan Anda belum bekerja/melanjutkan studi saat ini..."
                                      class="w-full h-36 rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium focus:border-rose-500 focus:ring-rose-500">{{ old('bk_penghambat') }}</textarea>
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <div id="submit_area" class="hidden bg-white rounded-3xl border border-slate-200 shadow-sm p-5">
                        <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                            <a href="{{ route('alumni.dashboard') }}"
                               class="w-full sm:w-auto text-center bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-2xl font-black text-sm transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-2xl font-black text-sm shadow-lg transition">
                                Simpan Jawaban
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        function toggleDetailForm() {
            const status = document.getElementById('status_alumni').value;
            const submitArea = document.getElementById('submit_area');

            document.querySelectorAll('.status-form').forEach(form => {
                form.classList.add('hidden');
            });

            if (status) {
                submitArea.classList.remove('hidden');

                let formattedStatus = status.replace(' ', '_');
                const selectedForm = document.getElementById('form_' + formattedStatus);

                if (selectedForm) {
                    selectedForm.classList.remove('hidden');
                }
            } else {
                submitArea.classList.add('hidden');
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            toggleDetailForm();
        });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.25s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>