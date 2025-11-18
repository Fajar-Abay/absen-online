@extends('admin.layout.app')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid">

    <!-- JUDUL -->
    <h1 style="font-size: 45px; font-weight: 700; color: white;">
        Kelola Siswa
    </h1>

    <!-- HEADER AKSI -->
    <div class="d-flex justify-content-between align-items-center">

        <button class="btn d-flex align-items-center gap-2 shadow"
            style="background:#2D6780; color:white; padding:10px 25px; border-radius:30px; font-weight:600;">
            <i class="bi bi-people"></i> Siswa
        </button>

        <!-- TOMBOL TAMBAH -->
        <button class="btn shadow"
            data-bs-toggle="modal"
            data-bs-target="#modalCreateSiswa"
            style="width:45px; height:45px; border-radius:50%; background:#073B4C; color:white; font-size:22px;">
            +
        </button>
    </div>

    <!-- TABLE WRAPPER -->
    <div class="mt-4 p-4 shadow-lg" style="background:white; border-radius:25px;">

        <table class="table align-middle">
            <thead>
                <tr style="border-bottom: 2px solid #ccc;">
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($siswas as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->nisn }}</td>

                    <!-- Menampilkan nama kelas dari relasi -->
                    <td>{{ $s->kelas_id ? $s->kelas->tingkat : "-"}}</td>

                    <!-- Menampilkan nama jurusan dari relasi -->
                    <td>{{ $s->jurusan_id ? $s->jurusan->nama_jurusan : '-' }}</td>

                    <td class="d-flex gap-2">
                        <!-- EDIT BUTTON -->
                        <button class="btn btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEdit{{ $s->id }}"
                            style="background:#006B00; color:white;">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <!-- DELETE BUTTON -->
                        <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm"
                                style="background:#C62828; color:white;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="modalEdit{{ $s->id }}">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content"
                            style="background:#CADEE6; border-radius:40px; border:none;">

                            <div class="modal-body p-5">
                                <h2 class="text-center mb-4" style="font-weight:700; color:#073B4C;">
                                    Edit Siswa
                                </h2>

                                <form action="{{ route('siswa.update', $s->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="nama"
                                        class="form-control mb-3"
                                        placeholder="Nama Siswa"
                                        value="{{ $s->name }}" required>

                                    <input type="text" name="nisn"
                                        class="form-control mb-3"
                                        placeholder="NISN"
                                        value="{{ $s->nisn }}">

                                    <!-- KELAS -->
                                    <select name="kelas_id" class="form-select mb-3" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}"
                                                {{ $s->kelas_id == $k->id ? 'selected' : '' }}>
                                                <option value="{{ $k->id }}">{{ $k->tingkat }} {{ $k->jurusan->nama_jurusan }} {{ $k->sub_kelas }} </option>
                                            </option>
                                        @endforeach
                                    </select>

                                    <!-- JURUSAN -->
                                    <select name="jurusan_id" class="form-select mb-3" required>
                                        <option value="">Pilih Jurusan</option>
                                        @foreach($jurusan as $j)
                                            <option value="{{ $j->id }}"
                                                {{ $s->jurusan_id == $j->id ? 'selected' : '' }}>
                                                {{ $j->nama_jurusan }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <textarea name="keterangan" class="form-control mb-3" rows="3"
                                        placeholder="Keterangan">{{ $s->keterangan }}</textarea>

                                    <div class="d-flex justify-content-center gap-4 mt-4">
                                        <button class="btn px-5 py-2 shadow"
                                            style="background:#2D6780; color:white; border-radius:20px; font-weight:600;">
                                            Simpan
                                        </button>

                                        <button type="button" data-bs-dismiss="modal"
                                            class="btn px-5 py-2 shadow"
                                            style="background:#2D6780; color:white; border-radius:20px; font-weight:600;">
                                            Batal
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>

    </div>
</div>

<!-- MODAL CREATE -->
<div class="modal fade" id="modalCreateSiswa">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
            style="background:#CADEE6; border-radius:40px; border:none;">

            <div class="modal-body p-5">
                <h2 class="text-center mb-4" style="font-weight:700; color:#073B4C;">
                    Tambah Siswa
                </h2>

                <form method="POST" action="{{ route('siswa.store') }}">
                    @csrf

                    <input type="text" name="nama" class="form-control mb-3"
                        placeholder="Nama Siswa" required>

                    <input type="text" name="nisn" class="form-control mb-3"
                        placeholder="NISN">

                    <!-- DROPDOWN KELAS -->
                    <select name="kelas_id" class="form-select mb-3" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->tingkat }} {{ $k->jurusan->nama_jurusan }} {{ $k->sub_kelas }} </option>
                        @endforeach
                    </select>

                    <!-- DROPDOWN JURUSAN -->
                    <select name="jurusan_id" class="form-select mb-3" required>
                        <option value="">Pilih Jurusan</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>

                    <textarea name="keterangan" rows="3"
                        class="form-control mb-3"
                        placeholder="Keterangan (Opsional)"></textarea>

                    <div class="d-flex justify-content-center gap-4 mt-4">
                        <button class="btn px-5 py-2 shadow"
                            style="background:#2D6780; color:white; border-radius:20px; font-weight:600;">
                            Simpan
                        </button>

                        <button type="button" data-bs-dismiss="modal"
                            class="btn px-5 py-2 shadow"
                            style="background:#2D6780; color:white; border-radius:20px; font-weight:600;">
                            Batal
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
