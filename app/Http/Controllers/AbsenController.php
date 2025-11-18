<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use App\Models\AbsenGuru;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AbsenController extends Controller
{
    /**
     * FORM SISWA
     */
    public function createSiswa()
    {
        return view('admin.absen.create');
    }

    /**
     * FORM GURU
     */
    public function createGuru()
    {
        return view('admin.absen.create_guru');
    }

    /**
     * SIMPAN ABSENSI SISWA
     */
    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'nisn'     => 'required',
            'kelas'    => 'required',
            'jurusan'  => 'required',
            'tanggal'  => 'required|date',
        ]);

        try {
            $now = Carbon::now('Asia/Jakarta');
            $jamSekarang = $now->format('H:i:s');
            $jamInt = (int) $now->format('H');

            // Masuk (05:00 - 08:00)
            if ($jamInt >= 5 && $jamInt <= 8) {
                Absen::create([
                    'nama'       => $request->nama,
                    'nisn'       => $request->nisn,
                    'kelas'      => $request->kelas,
                    'jurusan'    => $request->jurusan,
                    'tanggal'    => $request->tanggal,
                    'jam_masuk'  => $jamSekarang,
                    'jam_keluar' => null,
                    'status'     => 'hadir'
                ]);

                return back()->with('success', 'Absen masuk siswa berhasil.');
            }

            // Pulang (15:00 - 19:00)
            if ($jamInt >= 15 && $jamInt <= 19) {
                $absen = Absen::where('nisn', $request->nisn)
                    ->where('tanggal', $request->tanggal)
                    ->first();

                if ($absen) {
                    $absen->update([
                        'jam_keluar' => $jamSekarang,
                    ]);
                    return back()->with('success', 'Absen pulang siswa berhasil.');
                }

                return back()->with('error', 'Belum absen masuk.');
            }

            // Alpa (09:00 - 14:59)
            if ($jamInt >= 9 && $jamInt < 15) {
                $sudahAbsen = Absen::where('nisn', $request->nisn)
                    ->where('tanggal', $request->tanggal)
                    ->exists();

                if (!$sudahAbsen) {
                    Absen::create([
                        'nama'       => $request->nama,
                        'nisn'       => $request->nisn,
                        'kelas'      => $request->kelas,
                        'jurusan'    => $request->jurusan,
                        'tanggal'    => $request->tanggal,
                        'status'     => 'alpa'
                    ]);
                    return back()->with('warning', 'Siswa otomatis dicatat sebagai ALPA.');
                }
            }

            return back()->with('error', 'Waktu absen tidak valid.');
        } catch (\Exception $e) {
            Log::error('Error absen siswa: '.$e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    /**
     * SIMPAN ABSENSI GURU (tanpa alpa)
     */
    public function storeGuru(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'nip'      => 'nullable',
            'jabatan'  => 'nullable',
            'tanggal'  => 'required|date',
            'status'   => 'required|in:hadir,izin,sakit',
        ]);

        try {
            $now = Carbon::now('Asia/Jakarta');
            $jamSekarang = $now->format('H:i:s');

            // GURU BEBAS ABSEN KAPAN SAJA
            AbsenGuru::create([
                'nama'       => $request->nama,
                'nip'        => $request->nip,
                'jabatan'    => $request->jabatan,
                'tanggal'    => $request->tanggal,
                'jam_masuk'  => $jamSekarang,
                'jam_keluar' => null,
                'status'     => $request->status,
            ]);

            return back()->with('success', 'Absen guru berhasil disimpan.');

        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat menyimpan absen guru', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data'  => $request->all()
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menyimpan absen guru.');
        }
    }
}