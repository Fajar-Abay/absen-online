@extends('admin.layout.app')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid">

    <!-- JUDUL -->
    <h1 style="font-size: 45px; font-weight: 700; color: white;">
        Kelola Guru
    </h1>

    <!-- HEADER AKSI -->
    <div class="d-flex justify-content-between align-items-center">

        <button class="btn d-flex align-items-center gap-2 shadow"
            style="
                background:#2D6780;
                color:white;
                padding:10px 25px;
                border-radius:30px;
                font-weight:600;
            ">
            <i class="bi bi-person"></i> Guru
        </button>

        <!-- TOMBOL TAMBAH -->
        <button class="btn shadow"
            data-bs-toggle="modal"
            data-bs-target="#modalCreateGuru"
            style="
                width:45px;
                height:45px;
                border-radius:50%;
                background:#073B4C;
                color:white;
                font-size:22px;
            ">
            +
        </button>
    </div>

    <!-- TABLE WRAPPER -->
    <div class="mt-4 p-4 shadow-lg" style="background:white; border-radius:25px;">

        <table class="table align-middle">
            <thead>
                <tr style="border-bottom: 2px solid #ccc;">
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($guru as $i => $g)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $g->nama }}</td>
                    <td>{{ $g->nip }}</td>
                    <td>{{ $g->jabatan }}</td>

                    <td class="d-flex gap-2">

                        <!-- EDIT -->
                        <button class="btn btn-sm"
                            style="background:#006B00; color:white;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEdit{{ $g->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <!-- HAPUS -->
                        <form action="{{ route('guru.destroy', $g->id) }}" method="POST">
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
                <div class="modal fade" id="modalEdit{{ $g->id }}">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content"
                             style="background:#CADEE6; border-radius:40px; border:none;">

                            <div class="modal-body p-5">
                                <h2 class="text-center mb-4" style="font-weight:700; color:#073B4C;">
                                    Edit Guru
                                </h2>

                                <form method="POST" action="{{ route('guru.update', $g->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <!-- NAMA -->
                                    <input type="text" class="form-control mb-3"
                                           name="nama"
                                           value="{{ $g->nama }}"
                                           placeholder="Nama Guru" required>

                                    <!-- NIP -->
                                    <input type="text" class="form-control mb-3"
                                           name="nip"
                                           value="{{ $g->nip }}"
                                           placeholder="NIP">

                                    <!-- JABATAN -->
                                    <input type="text" class="form-control mb-3"
                                           name="jabatan"
                                           value="{{ $g->jabatan }}"
                                           placeholder="Jabatan">

                                    <!-- BUTTONS -->
                                    <div class="d-flex justify-content-center gap-4 mt-4">
                                        <button class="btn px-5 py-2 shadow"
                                                style="
                                                    background:#2D6780;
                                                    color:white;
                                                    border-radius:20px;
                                                    font-weight:600;
                                                ">
                                            Simpan
                                        </button>

                                        <button type="button" data-bs-dismiss="modal"
                                                class="btn px-5 py-2 shadow"
                                                style="
                                                    background:#2D6780;
                                                    color:white;
                                                    border-radius:20px;
                                                    font-weight:600;
                                                ">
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
<div class="modal fade" id="modalCreateGuru">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
             style="background:#CADEE6; border-radius:40px; border:none;">

            <div class="modal-body p-5">
                <h2 class="text-center mb-4" style="font-weight:700; color:#073B4C;">
                    Tambah Guru
                </h2>

                <form method="POST" action="{{ route('guru.store') }}">
                    @csrf

                    <!-- NAMA -->
                    <input type="text" class="form-control mb-3"
                           name="nama"
                           placeholder="Nama Guru" required>

                    <!-- NIP -->
                    <input type="text" class="form-control mb-3"
                           name="nip"
                           placeholder="NIP">

                    <!-- JABATAN -->
                    <input type="text" class="form-control mb-3"
                           name="jabatan"
                           placeholder="Jabatan">

                    <!-- BUTTONS -->
                    <div class="d-flex justify-content-center gap-4 mt-4">
                        <button class="btn px-5 py-2 shadow"
                                style="
                                    background:#2D6780;
                                    color:white;
                                    border-radius:20px;
                                    font-weight:600;
                                ">
                            Simpan
                        </button>

                        <button type="button" data-bs-dismiss="modal"
                                class="btn px-5 py-2 shadow"
                                style="
                                    background:#2D6780;
                                    color:white;
                                    border-radius:20px;
                                    font-weight:600;
                                ">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ✨ Auto fade-out alert --}}
<script>
    setTimeout(() => {
        let alert = document.querySelector('.alert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 3000);
</script>

@endsection
