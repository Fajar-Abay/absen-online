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
            Tambah Absen Guru
        </h2>

        {{-- 🟢 ALERT SECTION --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center fw-semibold" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-center fw-semibold" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- 🔴 END ALERT SECTION --}}

        <form method="POST" action="{{ route('absen.guru.store') }}">
            @csrf

            <!-- NAMA -->
            <input type="text" class="form-control mb-3"
                   name="nama"
                   placeholder="Nama Guru"
                   required>

            <!-- NIP -->
            <input type="text" class="form-control mb-3"
                   name="nip"
                   placeholder="NIP">

            <!-- JABATAN -->
            <input type="text" class="form-control mb-3"
                   name="jabatan"
                   placeholder="Jabatan">

            <!-- TANGGAL -->
            <div class="mb-3">
                <div class="input-group">
                    <input type="date"
                           class="form-control"
                           name="tanggal"
                           value="{{ date('Y-m-d') }}"
                           required>
                    <span class="input-group-text">
                        <i class="bi bi-calendar-event"></i>
                    </span>
                </div>
            </div>

            <!-- STATUS -->
            <div class="mb-3">
                <select name="status" class="form-control" required>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </div>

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
