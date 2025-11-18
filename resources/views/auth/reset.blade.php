<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
      width: 380px;
    }
    .login-card {
      background: #C6D7E0;
      padding: 50px 50px 70px;
      border-radius: 25px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      text-align: center;
    }
    .form-control {
      border-radius: 20px;
      padding: 10px 15px;
      font-size: 14px;
      border: none;
    }
    .btn-login {
      position: absolute;
      bottom: -28px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #104A63;
      color: white;
      width: 200px;
      border: none;
      border-radius: 15px;
      padding: 10px 0;
      font-weight: 600;
      box-shadow: 0 8px 15px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <form id="reset-form" action="{{ route('password.reset') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="text" name="phone" class="form-control" placeholder="Masukan No HP..." required>
        </div>
        <div class="mb-3">
          <input type="text" name="reset_code" class="form-control" placeholder="Kode Reset..." required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password Baru..." required>
        </div>
        <div class="mb-3">
          <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password..." required>
        </div>
      </form>
    </div>
    <button type="submit" form="reset-form" class="btn-login">Reset Password</button>
  </div>
</body>
</html>
