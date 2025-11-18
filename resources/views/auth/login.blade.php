<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Guru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to bottom, #104A63, #4A829A);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      margin: 0;
    }

    .login-container {
      position: relative;
      width: 360px; /* Card ramping */
    }

    .login-card {
      background: #C6D7E0;
      padding: 60px 45px 40px;
      border-radius: 25px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      position: relative;
      text-align: center;
      /* Beri margin bawah agar ada ruang untuk tombol */
      margin-bottom: 30px; 
      /* KUNCI 1: Card harus punya z-index lebih tinggi */
      z-index: 2;
    }

    .avatar {
      width: 90px;
      height: 90px;
      background-color: #104A63;
      border-radius: 50%;
      position: absolute;
      top: -45px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-size: 42px;
      box-shadow: 0 5px 12px rgba(0,0,0,0.25);
      z-index: 3; /* Avatar harus di paling depan */
    }

    .form-control {
      border-radius: 20px;
      padding: 10px 15px;
      font-size: 14px;
      border: none;
    }

    .form-control:focus {
      box-shadow: 0 0 6px rgba(16,74,99,0.4);
      outline: none;
    }

    .forgot {
      text-align: right;
      font-size: 13px;
      color: #083445;
      font-style: italic;
      margin-top: 5px;
    }

    .forgot a {
      text-decoration: none;
      color: #083445;
    }

    .btn-login {
      /* Tombol sekarang relatif ke .login-container */
      position: absolute;
      /* Posisi 'bottom' disesuaikan
        margin-bottom card 30px, kita taruh di 10px dari bawah
        Ini akan membuatnya overlap 20px + tinggi tombol
      */
      bottom: 5px; 
      left: 50%;
      transform: translateX(-50%);
      
      background-color: #104A63;
      color: white;
      width: 160px;
      border: none;
      border-radius: 15px;
      padding: 10px 0;
      font-weight: 600;
      font-size: 16px; 
      box-shadow: 0 8px 15px rgba(0,0,0,0.3);
      /* KUNCI 2: Tombol punya z-index lebih rendah dari card */
      z-index: 1; 
      transition: all 0.2s ease-in-out;
    }

    .btn-login:hover {
      background-color: #083445;
      transform: translateX(-50%) translateY(1px);
      box-shadow: 0 5px 10px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>
  
  <div class="login-container">
    
    <div class="login-card">
      <div class="avatar">
        <i class="bi bi-person-fill"></i>
      </div>

      <form id="login-form" action="{{ route('login.post') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Masukan Email...." required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Masukan Password...." required>
        </div>
        <div class="forgot">
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
      </form>
      
      </div>
    
    <button type="submit" form="login-form" class="btn-login">Login</button>

  </div>
</body>
</html>