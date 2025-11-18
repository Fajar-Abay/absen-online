<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KehadiranExport;

class KehadiranController extends Controller
{
    // Hapus constructor karena Laravel 12 tidak pakai $this->middleware() lagi

    public function index(Request $request)
    {
        $query = Kehadiran::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('search')) {
            $query->where('nama_siswa', 'like', '%' . $request->search . '%');
        }

        $kehadiran = $query->paginate(10);

        $rekap = [
            'hadir' => Kehadiran::where('keterangan', 'Hadir')->count(),
            'izin'  => Kehadiran::where('keterangan', 'Izin')->count(),
            'sakit' => Kehadiran::where('keterangan', 'Sakit')->count(),
            'alpa'  => Kehadiran::where('keterangan', 'Alpa')->count(),
        ];

        return view('guruu.kehadiran.index', compact('kehadiran', 'rekap'));
    }

    public function exportExcel()
    {
        return Excel::download(new KehadiranExport, 'rekap_kehadiran.xlsx');
    }
}
