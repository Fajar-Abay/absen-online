<?php

namespace App\Http\Controllers;

use App\Models\GuruProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GuruProfileController extends Controller
{
    // 🔹 Tampilkan profil guru
    public function index()
    {
        $profile = GuruProfile::where('user_id', Auth::id())->first();
        return view('guruu.guru.profil', compact('profile'));
    }

    // 🔹 Halaman edit profil
    public function edit()
    {
        $profile = GuruProfile::where('user_id', Auth::id())->first();
        return view('guru.editprofil', compact('profile'));
    }

    // 🔹 Update data atau foto profil
    public function update(Request $request)
    {
        // Ambil profil berdasarkan user login
        $profile = GuruProfile::where('user_id', Auth::id())->first();

        // Jika belum ada, buat baru (biar nggak error Not Found)
        if (!$profile) {
            $profile = new GuruProfile();
            $profile->user_id = Auth::id();
        }

        // Validasi input
        $request->validate([
            'nama' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
            'mapel' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Ambil data inputan
        $data = $request->only(['nama', 'nip', 'mapel']);

        // Kalau ada upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau bukan default
            if ($profile->foto && $profile->foto !== 'default.png' && Storage::exists('public/' . $profile->foto)) {
                Storage::delete('public/' . $profile->foto);
            }

            // Simpan foto baru ke folder storage/app/public/foto-guru
            $path = $request->file('foto')->store('foto-guru', 'public');
            $data['foto'] = $path;
        }

        // Update atau isi data profil
        $profile->fill($data);
        $profile->save();

        // Kembali ke halaman profil dengan pesan sukses
        return redirect()->route('guru.profil')->with('success', 'Profil berhasil diperbarui!');
    }
}
