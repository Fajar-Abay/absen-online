<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use App\Models\AbsenGuru;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AbsenExport;
use App\Exports\AbsenGuruExport; // <-- tambahkan ini

class LaporanController extends Controller
{
    /**
     * LAPORAN SISWA
     */
    public function laporanSiswa(Request $request)
    {
        $kelas = $request->input('kelas');

        $data = Absen::when($kelas, function ($query, $kelas) {
                $query->where('kelas', 'LIKE', $kelas . ' %')
                      ->orWhere('kelas', $kelas);
            })
            ->orderByRaw('jam_masuk IS NULL, jam_masuk DESC')
            ->get();

        return view('admin.laporan.index', compact('data'));
    }

    /**
     * LAPORAN GURU
     */
    public function laporanGuru()
    {
        $data = AbsenGuru::orderBy('tanggal', 'desc')->get();
        return view('admin.laporan.laporan_guru', compact('data'));
    }

    /**
     * EXPORT EXCEL SISWA
     */
    public function exportExcel(Request $request)
    {
        $kelas = $request->input('kelas');
        $namaFile = $kelas
            ? "laporan_absensi_siswa_{$kelas}.xlsx"
            : "laporan_absensi_siswa_semua.xlsx";

        return Excel::download(new AbsenExport($kelas), $namaFile);
    }

    /**
     * ✅ EXPORT EXCEL GURU
     */
    public function exportExcelGuru()
    {
        $namaFile = "laporan_absensi_guru.xlsx";
        return Excel::download(new AbsenGuruExport, $namaFile);
    }
}
