<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pertanyaan Kuesioner') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.master-kuesioner.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Teks Pertanyaan</label>
                        <input type="text" name="teks_pertanyaan" required 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Seberapa sesuai pekerjaan Anda dengan jurusan?">
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700 mb-2">Kategori Variabel (K-Means)</label>
                        <select name="kategori" required class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="status">Status Alumni (X1)</option>
                            <option value="masa_tunggu">Masa Tunggu (X2)</option>
                            <option value="kesesuaian">Kesesuaian Jurusan (X3)</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">*Kategori ini menentukan kolom mana yang akan terisi di tabel kmeans_results.</p>
                    </div>

                    <hr class="my-6 border-gray-200">

                    <div class="mb-4 flex justify-between items-center">
                        <h4 class="font-bold text-gray-800 text-lg">Opsi Jawaban & Skor</h4>
                        <button type="button" onclick="tambahOpsi()" 
                                class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1 rounded-md border border-indigo-200 hover:bg-indigo-100 transition">
                            + Tambah Opsi
                        </button>
                    </div>
                    
                    <div id="opsi-container" class="space-y-3">
                        <div class="flex gap-4 p-3 bg-gray-50 rounded-lg border border-gray-100">
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-gray-500">Teks Pilihan</label>
                                <input type="text" name="opsi[]" required placeholder="Contoh: Sangat Sesuai" 
                                       class="w-full border-gray-300 rounded-md mt-1">
                            </div>
                            <div class="w-24">
                                <label class="text-xs font-semibold text-gray-500">Skor/Bobot</label>
                                <input type="number" name="skor[]" required placeholder="1-5" 
                                       class="w-full border-gray-300 rounded-md mt-1">
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-8 rounded-lg shadow-md transition">
                            Simpan Pertanyaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function tambahOpsi() {
            const container = document.getElementById('opsi-container');
            const newField = `
                <div class="flex gap-4 p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="flex-1">
                        <input type="text" name="opsi[]" required placeholder="Teks Pilihan" 
                               class="w-full border-gray-300 rounded-md">
                    </div>
                    <div class="w-24">
                        <input type="number" name="skor[]" required placeholder="Skor" 
                               class="w-full border-gray-300 rounded-md">
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', newField);
        }
    </script>
</x-app-layout>