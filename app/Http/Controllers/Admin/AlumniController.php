<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Jurusan; // PENTING: Harus di-import buat dropdown jurusan
use App\Models\User;    // PENTING: Harus di-import untuk proses pembuatan akun login
use Illuminate\Http\Request; 

class AlumniController extends Controller
{
    /**
     * Menampilkan daftar alumni dengan fitur Search dan Pagination.
     */
    public function index(Request $request)
{
    $search = $request->input('search');

    $alumni = Alumni::with('jurusan')
        ->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        })
        ->orderBy('id', 'asc')
        ->paginate(10);

    return view('alumni.index', compact('alumni', 'search'));
}

    /**
     * TAMPILAN FORM: Menampilkan halaman formulir tambah alumni
     */
    public function create()
    {
        // Ambil semua data jurusan dari database untuk pilihan dropdown di form
        $jurusan = Jurusan::all(); 
        
        // DISESUAIKAN: Mengarah ke folder views/alumni/create.blade.php sesuai struktur file lu
        return view('alumni.create', compact('jurusan'));
    }

    /**
     * PROSES SIMPAN: Memproses penyimpanan data dari form ke database + Otomatis Akun Login
     */
    public function store(Request $request)
    {
        // 1. Validasi Inputan Form
        $rules = [
            'nis'          => 'required|string|unique:alumnis,nis|max:50',
            'nama'         => 'required|string|max:255',
            'jurusan_id'   => 'required|exists:jurusans,id',
            'tahun_lulus'  => 'required|numeric|digits:4',
            'no_hp'        => 'nullable|string|max:20',
            'tgl_lahir'    => 'required|date', // Wajib karena dipakai buat password akun login
            'alamat'       => 'nullable|string',
        ];

        $messages = [
            'nis.required'         => 'NIS wajib diisi!',
            'nis.unique'           => 'NIS ini sudah terdaftar di sistem!',
            'nama.required'        => 'Nama lengkap alumni tidak boleh kosong!',
            'jurusan_id.required'  => 'Silahkan pilih jurusan alumni!',
            'tahun_lulus.required' => 'Tahun lulus wajib diisi!',
            'tahun_lulus.numeric'  => 'Tahun lulus harus berupa angka!',
            'tahun_lulus.digits'   => 'Tahun lulus harus berformat 4 digit angka (Contoh: 2022)!',
            'tgl_lahir.required'   => 'Tanggal lahir wajib diisi karena akan digunakan sebagai password default akun alumni!',
        ];

        $request->validate($rules, $messages);

        // 2. OTOMATISASI PASSWORD: Hilangkan tanda strip (-) pada tanggal lahir
        $passwordPolos = str_replace('-', '', $request->tgl_lahir);

        // Buat akun login baru di tabel `users`
        $user = User::create([
            'name'     => $request->nama,
            'username' => $request->nis, 
            'password' => bcrypt($passwordPolos), // Password terenkripsi dari format polos tanpa strip
            'role'     => 'alumni', 
        ]);

        // 3. Eksekusi Simpan ke Tabel Alumnis
        Alumni::create([
            'user_id'     => $user->id, 
            'nis'         => $request->nis,
            'nama'        => $request->nama,
            'jurusan_id'  => $request->jurusan_id,
            'tahun_lulus' => $request->tahun_lulus,
            'no_hp'       => $request->no_hp,
            'tgl_lahir'   => $request->tgl_lahir, // Di DB tetap tersimpan format tanggal standar pakai strip
            'alamat'      => $request->alamat,
        ]);

        // 4. Redirect kembali ke halaman tabel dengan pesan sukses
        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni dan akun login berhasil dibuat!');
    }

    /**
     * Menampilkan detail data alumni tertentu.
     */
    public function show($id)
    {
        $alumni = Alumni::with('jurusan')->findOrFail($id);
        
        // DISESUAIKAN: Mengarah ke folder views/alumni/show.blade.php sesuai struktur file lu
        return view('alumni.show', compact('alumni'));
    }

    /**
     * Menampilkan form edit data alumni
     */
    public function edit($id)
    {
        $alumni = Alumni::findOrFail($id);
        $jurusan = Jurusan::all(); // Mengambil data jurusan untuk dipasang di dropdown form edit

        return view('alumni.edit', compact('alumni', 'jurusan'));
    }

    /**
     * PROSES UPDATE: Memproses perubahan data dari form edit ke database
     */
    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);

        // Validasi input data
        $request->validate([
            'nis'         => 'required|string|max:50|unique:alumnis,nis,' . $id,
            'nama'        => 'required|string|max:255',
            'jurusan_id'  => 'required|exists:jurusans,id',
            'tahun_lulus' => 'required|numeric|digits:4',
        ]);

        // 1. Update juga data di tabel `users` yang berelasi agar username/nama login ikutan ganti
        if ($alumni->user_id) {
            $user = User::find($alumni->user_id);
            if ($user) {
                $user->update([
                    'name'     => $request->nama,
                    'username' => $request->nis, // Sinkronisasi NIS sebagai username login
                ]);
            }
        }

        // 2. Update data alumni utama ke database
        $alumni->update([
            'nis'         => $request->nis,
            'nama'        => $request->nama,
            'jurusan_id'  => $request->jurusan_id,
            'tahun_lulus' => $request->tahun_lulus,
        ]);

        // 🔴 DI SINI SUDAH DIUBAH: Mengembalikan admin ke nomor halaman asal berdasarkan input hidden 'page'
        return redirect()->route('admin.alumni.index', ['page' => $request->input('page', 1)])
                         ->with('success', 'Data alumni berhasil diperbarui di database!');
    }

    //ini detail alumni per taun
    public function detailTahun($tahun)
{
    $alumni = Alumni::with('jurusan')
        ->where('tahun_lulus', $tahun)
        ->get();

    return view('alumni.detail-tahun', compact('alumni', 'tahun'));
}

    /**
     * Menghapus data alumni sekaligus membersihkan akun login terkait
     */
    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);

        // OTOMATIS HAPUS AKUN LOGIN: Bersihkan data user terkait agar tidak memicu Unique Constraint di kemudian hari
        if ($alumni->user_id) {
            $user = User::find($alumni->user_id);
            if ($user) {
                $user->delete();
            }
        }

        // Hapus data alumni
        $alumni->delete();

        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni dan akun login berhasil dihapus dari database!');
    }
}