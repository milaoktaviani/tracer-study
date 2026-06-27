<x-guest-layout>
    <div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-tr from-blue-900 via-blue-800 to-slate-900 flex items-center justify-center px-4 py-8">

        <!-- Background Grid -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>

        <!-- Blur Background -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="w-72 h-72 sm:w-96 sm:h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">

            <!-- Logo -->
            <div class="mb-6 text-center flex flex-col items-center">
                <div class="bg-white p-2.5 rounded-2xl shadow-xl border border-white/20 mb-4">
                    <img src="{{ asset('images/logo-smk.png') }}"
                        alt="Logo SMK Al-Hadi"
                        class="h-12 sm:h-16 w-auto">
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    TRACER STUDY
                </h1>

                <p class="text-blue-300 font-bold uppercase text-xs tracking-widest mt-2 text-center">
                    SMK AL-HADI BANDUNG
                </p>
            </div>

            <!-- Card -->
            <div class="w-full bg-white/95 backdrop-blur-md rounded-[2rem] border border-white/20 shadow-[0_25px_60px_rgba(0,0,0,0.35)] px-6 sm:px-8 py-8 sm:py-10">

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Selamat Datang 👋
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Masuk untuk melihat perkembangan karirmu.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label
                            for="username"
                            class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                            Username / NISN
                        </label>

                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none"
                            placeholder="Masukkan Username atau NISN"
                            required
                            autofocus>

                        <x-input-error :messages="$errors->get('username')" class="mt-2 text-xs" />
                    </div>

                    <div>
                        <label
                            for="password"
                            class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password">

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                    </div>

                    <button
                        type="submit"
                        class="w-full py-4 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-xl shadow-xl transition uppercase tracking-widest text-xs">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">

                    <p class="text-sm text-gray-500">
                        Perlu bantuan login?

                        <a
                            href="https://wa.me/6283842707550?text=Halo%20Admin,%20saya%20alumni%20SMK%20Al-Hadi%20butuh%20bantuan%20akses%20login%20Tracer%20Study."
                            target="_blank"
                            class="text-blue-600 font-bold hover:underline">

                            Hubungi Admin Alumni
                        </a>
                    </p>

                    <p class="text-[10px] text-gray-400 mt-4">
                        Akses pendaftaran akun baru hanya tersedia melalui petugas sekolah (Admin).
                    </p>

                </div>

            </div>

            <div class="mt-8 flex justify-center items-center space-x-4 opacity-40">
                <span class="h-px w-8 bg-blue-300"></span>
                <p class="text-[10px] text-blue-200 font-bold uppercase tracking-widest italic">
                    V.1.0 - 2026
                </p>
                <span class="h-px w-8 bg-blue-300"></span>
            </div>

        </div>

    </div>
</x-guest-layout>