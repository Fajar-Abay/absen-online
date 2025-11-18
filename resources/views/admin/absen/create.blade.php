@extends('admin.layout.app')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="p-5 shadow-lg"
         style="
            background:#CADEE6;
            border-radius:40px;
            width:650px;
         ">

        <h2 class="text-center mb-4" style="font-weight:700; color:#073B4C;">
            Tambah Absen
        </h2>

        {{-- 🟢 ALERT SECTION --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center fw-semibold" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-center fw-semibold" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show text-center fw-semibold" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- 🔴 END ALERT SECTION --}}

        <form method="POST" action="{{ route('absen.siswa.store') }}">
            @csrf

            <!-- NAMA -->
            <input type="text" class="form-control mb-3"
                   name="nama"
                   placeholder="Nama Siswa">

            <!-- NISN -->
            <input type="text" class="form-control mb-3"
                   name="nisn"
                   placeholder="NISN">

            <!-- KELAS & JURUSAN -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <select class="form-control" name="kelas">
                        <option disabled selected hidden>Pilih Kelas</option>
                        <option>XII RPL 1</option>
                        <option>XII TKJ 1</option>
                        <option>XII RPL 2</option>
                        <option>XII TKJ 2</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <select class="form-control" name="jurusan">
                        <option disabled selected hidden>Pilih Jurusan</option>
                        <option>RPL</option>
                        <option>TKJ</option>
                        <option>MM</option>
                    </select>
                </div>
            </div>

            <!-- TANGGAL -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="input-group">
                        <input type="date" 
                               class="form-control"
                               name="tanggal"
                               value="{{ date('Y-m-d') }}">
                        <span class="input-group-text">
                            <i class="bi bi-calendar-event"></i>
                        </span>
                    </div>
                </div>
            </div>

            

            <!-- STATUS -->
            <input type="hidden" name="status" value="hadir">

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

                <button type="reset" class="btn px-5 py-2 shadow"
                        style="
                            background:#2D6780;
                            color:white;
                            border-radius:20px;
                            font-weight:600;
                        ">
                    Reset
                </button>

            </div>

        </form>

    </div>
</div>

{{-- ✨ auto fade-out alert --}}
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
