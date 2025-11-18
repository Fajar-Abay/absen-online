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

    .btn-success {
        background-color: #0C7A2E;
        border: none;
        padding: 10px 25px;
        border-radius: 20px;
        font-weight: 600;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: 0.3s;
    }

    .btn-success:hover {
        background-color: #0A6526;
        transform: translateY(-2px);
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

    .badge {
        font-size: 0.9rem;
        padding: 6px 10px;
    }
</style>

<div class="container py-5">

    {{-- 🔹 Baris 1: Judul --}}
    <div class="mb-3">
        <h2 class="mb-0">Laporan Absensi</h2>
    </div>

    {{-- 🔹 Baris 2: kiri = tombol laporan, kanan = filter + export --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        {{-- 🔸 KIRI --}}
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2 mb-md-0">
            <a href="{{ route('laporan.siswa') }}" 
               class="btn btn-primary px-3 py-2 fw-semibold"
               style="background-color:#22577E; border:none; border-radius:20px;">
               🧑‍🎓 Siswa
            </a>

            <a href="{{ route('laporan.guru') }}" 
               class="btn btn-info px-3 py-2 fw-semibold"
               style="background-color:#2D6780; border:none; border-radius:20px;">
               👩‍🏫 Guru
            </a>
        </div>

        {{-- 🔸 KANAN --}}
        <div class="d-flex flex-wrap align-items-center gap-2 justify-content-end">
            <form id="filterForm" method="GET" 
                  class="d-flex gap-2 flex-wrap align-items-center">
                <select name="kelas" class="form-select w-auto" onchange="this.form.submit();">
                    <option value="">-- Semua Kelas --</option>
                    <option value="X" {{ request('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                    <option value="XI" {{ request('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                    <option value="XII" {{ request('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                </select>
                <a href="{{ route('laporan.siswa') }}" class="btn btn-secondary">Reset</a>
            </form>

            <form method="GET" action="{{ route('laporan.exportExcel') }}">
                <input type="hidden" name="kelas" value="{{ request('kelas') }}">
                <button type="submit" class="btn btn-success">Export Excel</button>
            </form>
        </div>
    </div>

    {{-- ✅ Tabel data --}}
    <div class="table-responsive table-container mt-3">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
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
                    <td>{{ $d->nisn }}</td>
                    <td>{{ $d->kelas }}</td>
                    <td>{{ $d->jurusan }}</td>
                    <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</td>
                    <td>{{ $d->jam_masuk ?? '-' }}</td>
                    <td>{{ $d->jam_keluar ?? '-' }}</td>
                    <td>
                        @if($d->status == 'hadir')
                            <span class="badge bg-success">Hadir</span>
                        @elseif($d->status == 'alpa')
                            <span class="badge bg-danger">Alpa</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($d->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Belum ada data absensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
