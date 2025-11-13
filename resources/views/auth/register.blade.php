<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>DNSC LMS - Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-hero-bg d-flex justify-content-center align-items-center vh-100">

  <div class="container">
    <div class="row justify-content-center align-items-center">

      <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
        <div class="d-flex flex-column align-items-center align-items-md-start">
          <img src="{{ asset('images/dnsc_logo.png') }}" alt="DNSC Logo" class="img-fluid mb-3" style="max-height: 160px;">
          <h1 class="text-gradient">Davao del Norte State College</h1>
          <h2 class="text-gradient">Library Management System</h2>
          <p class="mt-3 text-muted">
            Create your account to manage library resources, access books, 
            and track your activity efficiently.
          </p>
        </div>
      </div>

      <div class="col-md-5">
        <div class="auth-card card p-5 shadow-lg">
          <h2 class="text-gradient text-center mb-4">Register Account</h2>
          
          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('register') }}" method="POST" id="registerForm">
            @csrf

            <div class="mb-3">
              <select class="form-select" id="role" name="role" required>
                <option selected disabled>Select Role</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
                <option value="head librarian" {{ old('role') == 'head librarian' ? 'selected' : '' }}>Head Librarian</option>
                <option value="library assistant" {{ old('role') == 'library assistant' ? 'selected' : '' }}>Library Assistant</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
              </select>
            </div>

            <div class="row mb-3">
              <div class="col">
                <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First name" value="{{ old('firstName') }}" required>
              </div>
              <div class="col">
                <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last name" value="{{ old('lastName') }}" required>
              </div>
            </div>

            <div class="mb-3">
              <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3 position-relative">
              <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
              <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" id="togglePassword" style="border: none; background: none; color: #6c757d;">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
            <div class="mb-3 position-relative">
              <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" placeholder="Confirm your password" required>
              <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y pe-3" id="toggleConfirmPassword" style="border: none; background: none; color: #6c757d;">
                <i class="bi bi-eye" id="eyeIconConfirm"></i>
              </button>
            </div>

            <button type="submit" class="btn btn-gradient-green w-100">Register</button>
          </form>

          <p class="mt-3 text-center">Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>
      </div>

    </div>
  </div>

  <script>
    // Ensure CSRF token is present
    document.addEventListener('DOMContentLoaded', function() {
      const csrfToken = document.querySelector('meta[name="csrf-token"]');
      const csrfInput = document.querySelector('input[name="_token"]');
      
      if (!csrfInput || !csrfInput.value) {
        console.error('CSRF token missing!');
        if (csrfToken && csrfToken.content) {
          const form = document.getElementById('registerForm');
          if (form) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = '_token';
            hiddenInput.value = csrfToken.content;
            form.appendChild(hiddenInput);
          }
        }
      }
    });

    // Setup CSRF token for AJAX requests
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (token && window.axios) {
      window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
    }

    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
      }
    });

    // Toggle confirm password visibility
    document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
      const confirmPasswordInput = document.getElementById('confirmPassword');
      const eyeIconConfirm = document.getElementById('eyeIconConfirm');
      
      if (confirmPasswordInput.type === 'password') {
        confirmPasswordInput.type = 'text';
        eyeIconConfirm.classList.remove('bi-eye');
        eyeIconConfirm.classList.add('bi-eye-slash');
      } else {
        confirmPasswordInput.type = 'password';
        eyeIconConfirm.classList.remove('bi-eye-slash');
        eyeIconConfirm.classList.add('bi-eye');
      }
    });
  </script>

</body>
</html>


