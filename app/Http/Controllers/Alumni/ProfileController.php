<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman form edit profil alumni.
     */
    public function edit()
    {
        // Mengambil data profil alumni yang sedang login (relasi dari User)
        $alumni = Auth::user()->alumni;
        return view('alumni.profile-edit', compact('alumni'));
    }

    /**
     * Memproses pembaruan data profil dan password.
     */
    public function update(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $alumni = $user->alumni;

    $request->validate([
        'no_hp'   => 'required|max:15',
        'alamat'  => 'required',
        'password' => ['nullable', 'confirmed', Password::defaults()],
    ]);

    // Update data alumni
    $alumni->update([
        'no_hp'  => $request->no_hp,
        'alamat' => $request->alamat,
    ]);

    // Logika pesan dinamis
    $pesan = "Profil berhasil diperbarui!";

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
        $user->save();
        $pesan = "Profil dan password berhasil diperbarui!";
    }

    return redirect()->route('alumni.dashboard')->with('success', $pesan);
}
}