<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password</title>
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
      width: 380px;
    }
    .login-card {
      background: #C6D7E0;
      padding: 60px 50px 70px;
      border-radius: 25px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
      position: relative;
      text-align: center;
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
      z-index: 3;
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

      <form id="forgot-form" action="{{ route('password.sendCode') }}" method="POST" class="mt-4">
        @csrf
        <div class="mb-3">
          <input type="text" name="phone" class="form-control" placeholder="Masukan No HP..." required>
        </div>
      </form>
    </div>

    <button type="submit" form="forgot-form" class="btn-login">Send Password Reset Code</button>
  </div>
</body>
</html>
