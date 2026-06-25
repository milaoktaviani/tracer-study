<x-app-layout>
    <div class="py-16 bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen flex items-center">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8 w-full">
            <div class="bg-white overflow-hidden shadow-2xl rounded-2xl p-8 border border-gray-100 text-center relative">
                
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6 animate-bounce-short">
                    <svg class="h-12 w-12 text-green-600" xmlns="http://www.w3.org/2000/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold text-gray-900 mb-2 tracking-tight">
                    Pengisian Berhasil! 🎉
                </h2>
                <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-6">
                    Tracer Study &bull; Periode 2026
                </p>

                <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-xl text-left mb-8 shadow-sm">
                    <p class="text-xs font-bold text-indigo-900 uppercase tracking-wide mb-1">Pesan Untukmu:</p>
                    <p class="text-sm text-gray-700 italic leading-relaxed">
                        "Setiap langkah kecil yang kamu ambil hari ini adalah fondasi bagi kesuksesan besar di masa depan. Teruslah berproses, bermimpi tinggi, dan tetap semangat meniti kariermu, ya! Kontribusimu sangat berarti bagi almamater."
                    </p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('alumni.dashboard') }}" class="w-full inline-flex justify-center items-center py-3 px-6 border border-transparent shadow-md text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition transform active:scale-95 duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11V10a1 1 0 011 1v9a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Kembali ke Dashboard
                    </a>
                </div>

                <p class="text-xs text-gray-400 mt-6">Project Tracer Study Alumni &copy; 2026</p>
            </div>
        </div>
    </div>

    <style>
        .animate-bounce-short {
            animation: bounce 1.2s ease-in-out infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
    </style>
</x-app-layout>