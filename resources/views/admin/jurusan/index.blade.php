@extends('admin.layout.app')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .floating-btn {
        width: 55px;
        height: 55px;
        background: #064d61;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 28px;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: 0.2s;
    }
    .floating-btn:hover {
        background: #053d4c;
        transform: scale(1.05);
    }
</style>

<div class="container py-5">

    <!-- JUDUL -->
    <h1 class="fw-bold mb-4" style="font-size: 45px; color:white;">Jurusan</h1>

    <!-- CARD TOTAL -->
    <div class="d-inline-block mb-4 p-4"
         style="
             background:#063f51;
             color:white;
             border-radius:30px;
             min-width:200px;
             text-align:center;
             font-size:22px;
             font-weight:600;
         ">
        Total Jurusan <br> {{ $jurusans->count() }}
    </div>

    <!-- BUTTON FLOATING -->
    <div class="position-absolute" style="right: 60px; top: 180px;">
        <div class="floating-btn" data-bs-toggle="modal" data-bs-target="#createJurusanModal">
            <i class="bi bi-plus"></i>
        </div>
    </div>

    <!-- CARD TABEL -->
    <div class="p-4 mt-4"
         style="
            background:white;
            border-radius:35px;
            box-shadow:0 8px 20px rgba(0,0,0,0.25);
         ">

        <table class="table mb-0" style="font-size:17px;">
            <thead>
                <tr class="text-center" style="font-weight:600;">
                    <th>Id</th>
                    <th>Nama Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($jurusans as $jurusan)
                <tr class="text-center align-middle">
                    <td>{{ $jurusan->id }}</td>
                    <td>{{ $jurusan->nama_jurusan }}</td>
                    <td>

                        <button class="btn btn-sm btn-outline-secondary me-1"
                            data-bs-toggle="modal"
                            data-bs-target="#editJurusanModal{{ $jurusan->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteJurusanModal{{ $jurusan->id }}">
                            <i class="bi bi-trash"></i>
                        </button>

                    </td>
                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="editJurusanModal{{ $jurusan->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header bg-warning">
                                <h5 class="modal-title fw-bold">Edit Jurusan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">
                                    <label class="fw-bold">Nama Jurusan</label>
                                    <input type="text" name="nama"
                                        class="form-control" required value="{{ $jurusan->nama_jurusan }}">
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning">Update</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                <!-- MODAL DELETE -->
                <div class="modal fade" id="deleteJurusanModal{{ $jurusan->id }}">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">

                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title fw-bold">Hapus Jurusan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body text-center">
                                Yakin ingin menghapus <br>
                                <b>{{ $jurusan->nama_jurusan }}</b>?
                            </div>

                            <div class="modal-footer justify-content-center">
                                <form action="{{ route('admin.jurusan.destroy', $jurusan->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger px-4">Ya</button>
                                </form>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                            </div>

                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>



<!-- Modal Create -->
<div class="modal fade" id="createJurusanModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: transparent;">

            <div class="p-4 mx-auto"
                style="
                    width: 520px;
                    background:#dbe7ea;
                    border-radius:35px;
                    box-shadow:0 12px 30px rgba(0,0,0,0.25);
                ">

                <!-- TITLE -->
                <h2 class="fw-bold text-center mb-4"
                    style="font-size:32px; color:#1b2c35;">
                    Tambah Jurusan
                </h2>

                <form action="{{ route('admin.jurusan.store') }}" method="POST">
                    @csrf

                    <input type="text" name="nama"
                        placeholder="Masukkan nama jurusan"
                        required
                        style="
                            width:100%;
                            height:60px;
                            border-radius:20px;
                            border:none;
                            font-size:17px;
                            padding:0 20px;
                            background:white;
                            box-shadow:0 3px 7px rgba(0,0,0,0.15);
                        "
                        class="mb-3">

                    <div class="d-flex justify-content-center gap-3">

                        <button type="submit"
                            style="
                                background:#087ea4;
                                color:white;
                                border:none;
                                padding:12px 40px;
                                border-radius:18px;
                                font-size:18px;
                                font-weight:600;
                                min-width:130px;
                                box-shadow:0 4px 12px rgba(0,0,0,0.25);
                            ">
                            Simpan
                        </button>

                        <button type="reset"
                            style="
                                background:#0b6a78;
                                color:white;
                                border:none;
                                padding:12px 40px;
                                border-radius:18px;
                                font-size:18px;
                                font-weight:600;
                                min-width:130px;
                                box-shadow:0 4px 12px rgba(0,0,0,0.25);
                            ">
                            Reset
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection
