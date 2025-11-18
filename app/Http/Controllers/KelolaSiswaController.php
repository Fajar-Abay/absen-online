<?php

namespace App\Http\Controllers;

use Log;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class KelolaSiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = User::where('type', 'siswa')
                ->with(['kelas', 'jurusan'])
                ->get();

        $kelas = Kelas::all();
        $jurusan = Jurusan::all();

        return view('admin.siswa.index', compact('siswas', 'kelas', 'jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi data
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'nisn' => 'required|string|max:20|unique:users,nisn',
                'kelas_id' => 'required|exists:kelas,id',
                'jurusan_id' => 'required|exists:jurusans,id',
            ]);

            // Cek jika validasi gagal
            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->back()

                    ->withErrors($validator)
                    ->withInput();
            }

            // Generate absen_code (Anda lupa ini!)
            $absenCode = 'SIS-' . $request->nisn . '-' . time();

            // Generate email
            $email = $request->email ?? strtolower(str_replace(' ', '', $request->nama)) . '@siswa.school.id';

            // Data yang akan disimpan
            $userData = [
                "name" => $request->nama,
                "nisn" => $request->nisn,
                "kelas_id" => $request->kelas_id,
                "jurusan_id" => $request->jurusan_id,
                "absen_code" => $absenCode,
                "email" => $email,
                "password" => bcrypt('password123'),
                "type" => "siswa",
                "role" => "users",
            ];

            // Simpan data ke database
            $user = User::create($userData);

            return redirect()->route('siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Log error detail

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $siswa = Siswa::findOrFail($id);
            $kelas = Kelas::all();
            $jurusan = Jurusan::all();
            return view('siswa.edit', compact('siswa', 'kelas', 'jurusan'));
        } catch (\Exception $e) {
            return redirect()->route('siswa.index')
                ->with('error', 'Data siswa tidak ditemukan');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            // Gunakan model User, bukan Siswa
            $user = User::findOrFail($id);

            // Validasi data
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'nisn' => 'required|string|max:20|unique:users,nisn,' . $id, // ✅ perbaiki tabel ke 'users'
                'kelas_id' => 'required|exists:kelas,id',
                'jurusan_id' => 'required|exists:jurusans,id',
            ], [
                'nama.required' => 'Nama siswa wajib diisi',
                'nisn.required' => 'NISN wajib diisi',
                'nisn.unique' => 'NISN sudah terdaftar',
                'kelas_id.required' => 'Kelas wajib dipilih',
                'kelas_id.exists' => 'Kelas yang dipilih tidak valid',
                'jurusan_id.required' => 'Jurusan wajib dipilih',
                'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan validasi');
            }

            // Update data dengan mapping field yang benar
            $user->update([
                'name' => $request->nama, // Map 'nama' dari form ke 'name' di database
                'nisn' => $request->nisn,
                'kelas_id' => $request->kelas_id,
                'jurusan_id' => $request->jurusan_id,
                // Tambahkan field lain jika diperlukan
            ]);

            return redirect()->route('siswa.index')
                ->with('success', 'Data siswa berhasil diupdate!');

        } catch (\Exception $e) {
            \Log::error('Error update siswa: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $siswa = User::findOrFail($id);
            $siswa->delete();

            return redirect()->route('siswa.index')
                ->with('success', 'Data siswa berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
