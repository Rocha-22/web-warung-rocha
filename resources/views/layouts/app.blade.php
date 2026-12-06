<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung Sembako')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-md navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">Warung Sembako Rocha</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse show" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profile*') ? 'active fw-bold' : '' }}" href="{{ url('/profile') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('katalog*') ? 'active fw-bold' : '' }}" href="{{ url('/katalog') }}">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('about*') ? 'active fw-bold' : '' }}" href="{{ url('/about') }}">Tentang & Kontak</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm px-3">Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white text-center py-3 border-top mt-auto">
        <div class="container">
            <span class="text-muted">&copy; 2026 Warung Sembako Rocha. Melayani Kebutuhan Harian Anda.</span>
        </div>
    </footer>

</body>
</html>