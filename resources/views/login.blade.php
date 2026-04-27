<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Monster School Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: url('{{ asset('assets/AsanSur.png') }}') center/cover no-repeat fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
background-size: 100% 100%;

    }

    .login-panel {
      width: 450px;
      background: rgba(128,27,3,0.65);
      border-radius: 30px;
      padding: 30px;
      box-shadow: 0 0 25px rgba(0,0,0,0.6);
      text-align: center;
    }

    .login-title {
      color: #fff;
      font-size: 28px;
      margin-bottom: 25px;
      font-weight: 600;
    }

    .input-box {
      background: #f39c12;
      border: 3px solid #d35400;
      border-radius: 8px;
      margin-bottom: 15px;
      padding: 0;
    }

    .input-box input {
      background: transparent;
      border: none;
      outline: none;
      width: 100%;
      padding: 12px 15px;
      color: #2c3e50;
      font-weight: 600;
    }

    .btn-login {
      background: #3b4cca;
      border: 3px solid #1e2a99;
      color: #fff;
      width: 100%;
      padding: 10px;
      font-size: 18px;
      font-weight: 600;
      border-radius: 8px;
      margin-top: 10px;
    }

    .monster-container {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      pointer-events: none;
    }

    .monster-left {
      position: absolute;
      left: 50px;
      bottom: 40px;
      height: 280px;
    }

    .monster-right {
      position: absolute;
      right: 40px;
      bottom: 30px;
      height: 300px;
    }

    .school-sign {
      position: absolute;
      top: 40px;
      left: 50%;
      transform: translateX(-50%);
      width: 420px;
    }
  </style>
</head>
<body>



  <!-- Login box -->
  <div class="login-panel">
    <div class="login-title">Login</div>

    <form method="POST" action="{{ url('/login') }}">
      @csrf

      <div class="input-box">
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" />
      </div>
      @error('email')<div class="text-danger">{{ $message }}</div>@enderror

      <div class="input-box">
        <input type="password" name="password" placeholder="Password" />
      </div>
      @error('password')<div class="text-danger">{{ $message }}</div>@enderror

      @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
      @endif

      <div class="text-start text-white mt-2 mb-3">
        <input type="checkbox" name="remember" /> Remember me
      </div>

      <button class="btn-login">Submit</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
