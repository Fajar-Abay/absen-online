@extends('admin.layout.app')

@section('content')
<style>
    body {
        background-color: #4A829A;
        font-family: 'Poppins', sans-serif;
    }

    h2 {
        font-weight: 700;
        color: white;
    }

    .table-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        padding: 10px;
        overflow: hidden;
    }

    thead {
        background: #E6F0F3;
        font-weight: 600;
    }

    th, td {
        vertical-align: middle;
        padding: 10px;
    }

    .btn-success {
        background-color: #0C7A2E;
        border: none;
        border-radius: 20px;
        padding: 10px 20px;
        font-weight: 600;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: 0.3s;
    }

    .btn-success:hover {
        background-color: #0A6526;
        transform: translateY(-2px);
    }
</style>

<div class="container py-5">

    {{-- 🔹 Judul di kiri --}}
    <h2 class="mb-4">Laporan Absensi Guru</h2>

    {{-- 🔹 Baris tombol kiri & kanan --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <a href="{{ route('laporan.siswa') }}" 
           class="btn btn-secondary px-4 py-2 fw-semibold mb-2" 
           style="border-radius:20px;">← Kembali</a>

        <form method="GET" action="{{ route('laporan.exportExcelGuru') }}" class="mb-2">
            <button type="submit" class="btn btn-success">
                Export Excel
            </button>
        </form>
    </div>

    {{-- ✅ Tabel data guru --}}
    <div class="table-responsive table-container mt-3">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->nip ?? '-' }}</td>
                        <td>{{ $d->jabatan ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</td>
                        <td>{{ $d->jam_masuk ?? '-' }}</td>
                        <td>{{ $d->jam_keluar ?? '-' }}</td>
                        <td>
                            @if($d->status == 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($d->status == 'izin')
                                <span class="badge bg-warning text-dark">Izin</span>
                            @else
                                <span class="badge bg-info text-dark">Sakit</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted">Belum ada data absen guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
