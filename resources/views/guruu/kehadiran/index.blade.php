<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #4A829A;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            background-color: #104A63;
            height: 100vh;
            color: white;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .sidebar img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            margin-bottom: 15px;
            border-radius: 10px;
        }
        .sidebar h4 {
            font-weight: 600;
            margin-bottom: 40px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            border-radius: 10px;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #22577E;
        }

        /* Main */
        .main {
            flex-grow: 1;
            padding: 40px;
        }

        /* Header */
        .main h2 {
            color: white;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* Statistik Box */
        .stat-box {
            padding: 20px;
            color: white;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            font-weight: 600;
            text-align: center;
            flex: 1;
        }
        .hadir { background-color: #073B4C; }
        .izin { background-color: #22577E; }
        .sakit { background-color: #5584AC; }
        .alpa { background-color: #95D1CC; color: #073B4C; }

        /* Tombol siswa */
        .btn-siswa {
            background-color: #38A3D2;
            color: white;
            font-weight: 600;
            border-radius: 50px;
            padding: 10px 25px;
            border: none;
            box-shadow: 0 3px 5px rgba(0,0,0,0.2);
        }
        .btn-siswa:hover {
            background-color: #2b90bc;
        }

        /* Tombol filter & export */
        .btn-filter {
            background-color: #192C34;
            color: white;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-filter:hover {
            background-color: #0f1c21;
        }
        .btn-export {
            background-color: #006B00;
            color: white;
            font-weight: 600;
            border-radius: 50px;
            padding: 10px 25px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.2);
        }
        .btn-export:hover {
            background-color: #004d00;
        }

        /* Table */
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        table th {
            background-color: #104A63;
            color: white;
            vertical-align: middle;
        }
        table td {
            vertical-align: middle;
        }

        /* Input */
        .form-control {
            border-radius: 50px;
            padding-left: 20px;
        }

    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar col-2">
        <img src="{{ asset('images/logo_halal-removebg-preview.png') }}" alt="Logo">
        <h4>SkoolTime</h4>
        <a href="#">Rekap Kehadiran</a>
        <a href="{{ route('guru.profil') }}">Profil</a>
        <a href="{{ route('login') }}">Logout</a>
    </div>

    <!-- Main content -->
    <div class="main col-10">
        <h2>Rekap Kehadiran</h2>

        <div class="d-flex gap-3 mb-4">
            <div class="stat-box hadir">Hadir : {{ $rekap['hadir'] }}</div>
            <div class="stat-box izin">Izin : {{ $rekap['izin'] }}</div>
            <div class="stat-box sakit">Sakit : {{ $rekap['sakit'] }}</div>
            <div class="stat-box alpa">Alpa : {{ $rekap['alpa'] }}</div>
        </div>

        <div class="mb-3">
            <button type="button" class="btn btn-siswa">
                👤 Siswa
            </button>
        </div>

        <form method="GET" class="d-flex gap-2 mb-4">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control w-25">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control w-50" placeholder="Cari siswa...">
            <button class="btn btn-filter px-4">Filter</button>
            <a href="{{ route('kehadiran.export') }}" class="btn btn-export">Export Excel</a>
        </form>

        <div class="card p-3">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kehadiran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_siswa }}</td>
                            <td>{{ $item->nisn }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td><i class="bi bi-eye"></i></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap Icon -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
