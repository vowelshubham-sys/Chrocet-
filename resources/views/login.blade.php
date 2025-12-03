@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MascheNSoul - Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      padding-top: 70px;
    }

    .auth-card {
      max-width: 400px;
      width: 100%;
      margin: auto;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<x-navbar />


  <main class="flex-grow-1 d-flex align-items-center w-100">
    <div class="auth-card card shadow-sm p-4">
      <h3 class="text-center fw-bold mb-4">Login</h3>
      <form action="{{ route('login.check') }}" method="POST">

        @csrf
        <div class="mb-3">
          <label for="loginEmail" class="form-label">Email address</label>
          <input type="email" name="email" id="loginEmail" class="form-control" placeholder="Enter email" required
            autocomplete="off">
        </div>
        <div class="mb-3">
          <label for="loginPassword" class="form-label">Password</label>
          <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter password"
            required autocomplete="off">
        </div>
        <div class="mb-3 text-end">
          <a href="#" class="small text-muted">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-danger w-100">Login</button>
      </form>
      <p class="text-center mt-3 mb-0">Don’t have an account?
        <a href="{{ url('/register') }}" class="text-danger fw-bold">Register</a>
      </p>
    </div>
  </main>

  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 MascheNSoul | All rights reserved</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
