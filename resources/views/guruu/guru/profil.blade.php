<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Guru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #4A829A;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* === SIDEBAR (sama persis seperti halaman Rekap Kehadiran) === */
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

        /* === PROFILE CONTENT === */
        .profile-wrapper {
            flex-grow: 1;
            padding: 40px 60px;
            color: white;
        }

        h1 {
            font-weight: 700;
            margin-bottom: 40px;
        }

        .profile-card {
            width: 70%;
            background: #6E96A1;
            padding: 90px 60px 70px 60px;
            border-radius: 40px;
            margin: auto;
            position: relative;
            margin-top: 120px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.18);
        }

        /* Avatar */
        .avatar {
            position: absolute;
            top: -95px;
            left: 50%;
            transform: translateX(-50%);
        }

        .avatar img {
            width: 160px;
            height: 160px;
            border-radius: 100%;
            border: 6px solid #4A829A;
            object-fit: cover;
            background: #fff;
        }

        /* Info Field */
        .info-box {
            background: #EEF5FA;
            padding: 18px 25px;
            border-radius: 18px;
            height: 55px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 17px;
            color: #2F2F2F;
            font-weight: 500;
        }

        /* Edit Button */
        .edit-btn {
            position: absolute;
            bottom: 25px;
            right: 25px;
            background: #0B3E53;
            width: 55px;
            height: 55px;
            border-radius: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 22px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
            transition: 0.2s;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #042C3C;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar col-2">
        <img src="{{ asset('images/logo_halal-removebg-preview.png') }}" alt="Logo">
        <h4>SkoolTime</h4>
        <a href="{{ route('kehadiran.index') }}">Rekap Kehadiran</a>
        <a href="{{ route('guru.profil') }}">Profil</a>
        <a href="{{ route('login') }}">Logout</a>
    </div>

    <!-- Content -->
    <div class="profile-wrapper">
        <h1>Profil</h1>

        <div class="profile-card">
            <!-- Avatar -->
            <div class="avatar">
                <img src="{{ asset('storage/' . ($profile->foto ?? 'default.png')) }}" alt="Foto Profil">
            </div>

            <br><br><br><br>

            <!-- Info -->
            <div class="info-box">Nama: {{ $profile->nama ?? '' }}</div>
            <div class="info-box">NIP: {{ $profile->nip ?? '-' }}</div>
            <div class="info-box">Mapel: {{ $profile->mapel ?? '-' }}</div>

            <!-- Edit Button -->
            <a href="{{ route('guru.profil.edit') }}" class="edit-btn">✏️</a>
        </div>
    </div>
</div>
</body>
</html>
