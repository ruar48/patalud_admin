<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      display: flex;
      flex-direction: row;
      box-shadow: 0 0 30px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
      max-width: 900px;
      width: 100%;
    }
    .login-form {
      padding: 40px;
      background-color: #fff;
      width: 50%;
    }
    .carousel-container {
      width: 50%;
    }
    .carousel-img {
      height: 100%;
      object-fit: cover;
    }
  </style>
</head>
<body>
  <div class="container-fluid login-wrapper">
    <div class="login-box">
      <!-- Left: Login Form -->
      <div class="login-form">
        <h2 class="mb-4 text-center">Login</h2>
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Enter email">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

      </div>

      <!-- Right: Carousel (Matching Height) -->
      <div class="carousel-container">
        <div id="loginCarousel" class="carousel slide h-100" data-bs-ride="carousel" data-bs-interval="3000">
          <div class="carousel-inner h-100">
            <div class="carousel-item active h-100">
              <img src="https://wallpaperaccess.com/full/4723250.jpg" class="d-block w-100 carousel-img" alt="Slide 1">
            </div>
            <div class="carousel-item h-100">
              <img src="https://wallpaperaccess.com/full/4723250.jpg" class="d-block w-100 carousel-img" alt="Slide 2">
            </div>
            <div class="carousel-item h-100">
              <img src="https://wallpaperaccess.com/full/4723250.jpg" class="d-block w-100 carousel-img" alt="Slide 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#loginCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#loginCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
