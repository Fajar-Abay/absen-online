@extends('admin.layout.app')

@section('content')

<div class="container mt-4">

    <h1 class="text-white fw-bold mb-4">Import Database</h1>

    {{-- IMPORT DATA SISWA --}}
    <div class="card card-custom p-4 mb-4">
        <div class=" import-header d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3" 
            style="background:#073B4C; color:white;">
            <span class="fs-5">👤</span>
            <span class="fw-semibold">Import Data Siswa</span>
        </div>

        <a href="#" class="btn btn-main mb-3">Download Contoh Template</a>

        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="fw-semibold mb-2">Pilih File Excel</label>

            <div class="file-input-container d-flex align-items-center border rounded bg-light mb-3">
                <label for="file_siswa" class="browse-btn px-3 py-2 bg-secondary-subtle border-end fw-medium" style="cursor:pointer;">
                    Browse..
                </label>
                <span id="file-name-siswa" class="file-name px-3 text-secondary">No file selected.</span>
                <input type="file" id="file_siswa" name="file_siswa" class="d-none"
                    onchange="updateFileName('file_siswa', 'file-name-siswa')">
            </div>

            <button class="btn btn-main">Import Siswa</button>
        </form>
    </div>

    {{-- IMPORT DATA GURU --}}
    <div class="card card-custom p-4 mb-4">
        <div class=" import-header d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3" 
            style="background:#073B4C; color:white;">
            <span class="fs-5">👨‍🏫</span>
            <span class="fw-semibold">Import Data Guru</span>
        </div>

        <a href="#" class="btn btn-main mb-3">Download Contoh Template</a>

        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="fw-semibold mb-2">Pilih File Excel</label>

            <div class="file-input-container d-flex align-items-center border rounded bg-light mb-3">
                <label for="file_guru" class="browse-btn px-3 py-2 bg-secondary-subtle border-end fw-medium" style="cursor:pointer;">
                    Browse..
                </label>
                <span id="file-name-guru" class="file-name px-3 text-secondary">No file selected.</span>
                <input type="file" id="file_guru" name="file_guru" class="d-none"
                    onchange="updateFileName('file_guru', 'file-name-guru')">
            </div>

            <button class="btn btn-main">Import Guru</button>
        </form>
    </div>

</div>

<script>
    function updateFileName(inputId, textId) {
        const input = document.getElementById(inputId);
        const text = document.getElementById(textId);
        text.textContent = input.files.length > 0 ? input.files[0].name : 'No file selected.';
    }
</script>

@endsection
