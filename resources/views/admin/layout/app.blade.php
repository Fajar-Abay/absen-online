<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SkoolTime')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #4A829A; font-family: Poppins, sans-serif; overflow-x: hidden; color: #073B4C; margin: 0; padding: 0; }
        .sidebar { width: 250px; height: 100vh; background: #0E4B63; padding-top: 20px; position: fixed; overflow-y: auto; overflow-x: hidden; }
        .sidebar-logo img { width: 70px; }
        .sidebar-logo h4 { color: #fff; font-weight: 700; margin-top: 10px; }
        .sidebar-link { color: #fff; font-weight: 600; padding: 12px 16px; text-decoration: none; display: block; border-radius: 12px; margin-bottom: 8px; background: #0E4B63; transition: all 0.25s ease; }
        .sidebar-link:hover { background: #1B607D; transform: translateY(-3px); box-shadow: 0 6px 10px rgba(0,0,0,0.15); }
        .dropdown-item:hover { background: #CADEE6 !important; color: #073B4C !important; border-radius: 8px; }
        .content { margin-left: 250px; padding: 25px; }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column align-items-center">
        <div class="sidebar-logo text-center mb-4">
            <img src="https://cdn-icons-png.flaticon.com/512/906/906334.png" alt="Logo">
            <h4>SkoolTime</h4>
        </div>
        <hr style="width: 80%; color: #ffffff3b;">
        <div class="w-100 px-4 mt-3">
            <a href="{{ route('siswa.index') }}" class="sidebar-link">Kelola Siswa</a>
            <a href="{{ route('guru.index') }}" class="sidebar-link">Kelola Guru</a>
            <a href="{{ route('admin.jurusan.index') }}" class="sidebar-link">Jurusan</a>
            <a href="{{ route('kelas.index') }}" class="sidebar-link">Kelas</a>
            <a href="{{ route('laporan.siswa') }}" class="sidebar-link">Laporan Absensi</a>
            <div class="dropdown mt-2">
                <a class="sidebar-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Tambah Absen</a>
                <ul class="dropdown-menu bg-light border-0 shadow-sm" style="border-radius: 10px;">
                    <li><a class="dropdown-item fw-semibold text-dark" href="{{ route('absen.guru.create') }}">👩‍🏫 Absen Guru</a></li>
                    <li><a class="dropdown-item fw-semibold text-dark" href="{{ route('absen.siswa') }}">🧑‍🎓 Absen Siswa</a></li>
                </ul>
            </div>
            <a href="{{ route('import.page') }}" class="sidebar-link mt-2">Import Database</a>
            <a href="{{ url('admin/barcode') }}" class="sidebar-link">Generate Barcode</a>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="sidebar-link w-100 text-start border-0 bg-transparent p-0">Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
