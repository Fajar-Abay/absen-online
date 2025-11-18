<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Profil Guru</title>

  {{-- Bootstrap & Font --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    body {
      margin: 0;
      background-color: #4A829A;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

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

    .content {
      flex-grow: 1;
      padding: 60px;
      color: white;
    }

    h1 {
      font-weight: 700;
      margin-bottom: 40px;
    }

    .edit-card {
      width: 70%;
      background: #6E96A1;
      padding: 90px 60px 70px 60px;
      border-radius: 40px;
      margin: 100px auto 0;
      position: relative;
      box-shadow: 0 10px 25px rgba(0,0,0,0.18);
    }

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

    input.form-control {
      height: 55px;
      font-size: 17px;
      border-radius: 20px;
      border: none;
      padding-left: 20px;
    }

    .save-btn {
      float: right;
      background: #0B3E53;
      color: white;
      border: none;
      padding: 10px 32px;
      font-size: 18px;
      border-radius: 12px;
      transition: background 0.3s, transform 0.2s;
    }

    .save-btn:hover {
      background: #062836;
      transform: scale(1.05);
    }

    label {
      font-weight: 500;
    }

    .alert {
      border-radius: 15px;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar col-2">
      <img src="{{ asset('images/logo_halal-removebg-preview.png') }}" alt="Logo">
      <h4>SkoolTime</h4>
      <a href="{{ route('kehadiran.index') }}">Rekap Kehadiran</a>
      <a href="{{ route('guru.profil') }}">Profil</a>
      <a href="{{ url('/logout') }}">Logout</a>
    </div>

    {{-- Content --}}
    <div class="content col-10">
      <h1>Edit Profil</h1>

      <div class="edit-card">
        {{-- Foto profil --}}
        <div class="avatar">
          <img src="{{ asset('storage/' . ($profile->foto ?? 'default.png')) }}" alt="Foto Profil">
        </div>

        <br><br><br><br>

        {{-- Pesan sukses --}}
        @if(session('success'))
          <div class="alert alert-success mt-2">
            {{ session('success') }}
          </div>
        @endif

        {{-- Pesan error --}}
        @if($errors->any())
          <div class="alert alert-danger mt-2">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

    <form action="{{ route('guru.profil.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nama</label>
    <input type="text" name="nama" value="{{ $profile->nama ?? '' }}" class="form-control mb-3">

    <label>NIP</label>
    <input type="text" name="nip" value="{{ $profile->nip ?? '' }}" class="form-control mb-3">

    <label>Mata Pelajaran</label>
    <input type="text" name="mapel" value="{{ $profile->mapel ?? '' }}" class="form-control mb-3">

    <label>Foto Profil</label>
    <input type="file" name="foto" class="form-control mb-3">

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

      </div>
    </div>
  </div>
</body>
</html>
