<?php

namespace App\Exports;

use App\Models\Kehadiran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KehadiranExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Kehadiran::select('nama_siswa', 'nisn', 'kelas', 'jurusan', 'keterangan', 'tanggal')->get();
    }

    public function headings(): array
    {
        return ['Nama Siswa', 'NISN', 'Kelas', 'Jurusan', 'Keterangan', 'Tanggal'];
    }
}
