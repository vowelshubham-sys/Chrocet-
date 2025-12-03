<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MascheNSoul - Register</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      padding-top: 70px;
    }

    .auth-card {
      max-width: 550px;
      width: 100%;
      margin: auto;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

<x-navbar />


  <main class="flex-grow-1 d-flex align-items-center">
    <div class="auth-card card shadow-sm p-4">
      <h3 class="text-center fw-bold mb-4">Register</h3>
      <form action="{{ route('register.store') }}" method="POST">

        @csrf
        <div class="mb-3">
          <label for="regName" class="form-label">Full Name</label>
          <input type="text" name="name" id="regName" class="form-control" placeholder="Enter full name" required>
        </div>
        <div class="mb-3">
          <label for="regEmail" class="form-label">Email address</label>
          <input type="email" name="email" id="regEmail" class="form-control" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label for="regPassword" class="form-label">Password</label>
          <input type="password" name="password" id="regPassword" class="form-control" placeholder="Enter password" required>
        </div>
        <div class="mb-3">
          <label for="regConfirmPassword" class="form-label">Confirm Password</label>
          <input type="password" name="password_confirmation" id="regConfirmPassword" class="form-control"
            placeholder="Re-enter password" required>
        </div>
        <button type="submit" class="btn btn-danger w-100">Register</button>
      </form>
      <p class="text-center mt-3 mb-0">Already have an account?
        <a href="{{ url('/login') }}" class="text-danger fw-bold">Login</a>
      </p>
    </div>
  </main>

  <footer class="bg-light text-center py-3 mt-auto">
    <small>&copy; 2025 MascheNSoul | All rights reserved</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
