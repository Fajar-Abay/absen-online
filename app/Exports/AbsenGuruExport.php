<?php

namespace App\Exports;

use App\Models\AbsenGuru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsenGuruExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    public function collection()
    {
        return AbsenGuru::select(
            'nama',
            'nip',
            'jabatan',
            'tanggal',
            'jam_masuk',
            'jam_keluar',
            'status'
        )
        ->orderBy('tanggal', 'desc')
        ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Guru',
            'NIP',
            'Jabatan',
            'Tanggal',
            'Jam Masuk',
            'Jam Keluar',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->nama,
            $row->nip ?? '-',
            $row->jabatan ?? '-',
            date('d-m-Y', strtotime($row->tanggal)),
            $row->jam_masuk ?? '-',
            $row->jam_keluar ?? '-',
            ucfirst($row->status),
        ];
    }
}
