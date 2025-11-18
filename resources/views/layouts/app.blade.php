<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DNSC LMS')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS Files (matching original structure) -->
    <link rel="stylesheet" href="{{ asset('css/book.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design.css') }}">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <input type="checkbox" id="sidebar-toggle">

    <div class="sidebar">
        <div class="profile-info">
            <i class="fas fa-user-circle"></i>
            <div class="profile-text">
                <h2>{{ Auth::user()->firstName ?? Auth::user()->name }}</h2>
            </div>
        </div>

        <nav class="nav flex-column text-start">
            @yield('sidebar-menu')
            <a href="{{ route('logout') }}" class="nav-link fw-bold" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt me-2"></i><span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </nav>
    </div>

    <div class="sidebar-overlay"></div>
    <div class="content flex-grow-1">
        <div class="top-header d-flex justify-content-between align-items-center mb-4 bg-white border-bottom">
            <div class="d-flex align-items-center gap-2">
                <label for="sidebar-toggle" class="toggle-btn d-lg-none">☰</label>
                <h3 class="mb-0 fw-semibold text-success">@yield('page-title', 'Dashboard')</h3>
            </div>

            <div class="d-flex align-items-center">
                <div class="text-end">
                    <span class="fw-bold text-success d-block">Library MS</span>
                    <small class="text-muted">Management System</small>
                </div>
                <img src="{{ asset('images/dnsc_logo.png') }}" alt="DNSC Logo" style="height:50px;">
            </div>
        </div>

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Vue.js and custom JS (optional, loaded via Vite only if built) -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/app.js'])
    @endif
    @stack('scripts')
</body>
</html>

