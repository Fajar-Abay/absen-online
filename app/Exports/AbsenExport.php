<?php

namespace App\Exports;

use App\Models\Absen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsenExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $kelas;

    public function __construct($kelas = null)
    {
        $this->kelas = $kelas;
    }

    public function collection()
    {
        $query = Absen::query();

        if ($this->kelas) {
            $query->where('kelas', 'LIKE', $this->kelas . ' %')
      ->orWhere('kelas', $this->kelas);
        }

        return $query->select(
            'nama',
            'nisn',
            'kelas',
            'jurusan',
            'tanggal',
            'jam_masuk',
            'jam_keluar',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'NISN',
            'Kelas',
            'Jurusan',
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
            $row->nisn,
            $row->kelas,
            $row->jurusan,
            date('d-m-Y', strtotime($row->tanggal)),
            $row->jam_masuk ?? '-',
            $row->jam_keluar ?? '-',
            ucfirst($row->status),
        ];
    }
}
