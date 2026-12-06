<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Warung Sembako Rocha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex min-vh-100">
        <aside class="bg-dark text-white p-3 d-flex flex-column justify-content-between position-sticky top-0 vh-100 overflow-y-auto" style="width: 240px; flex-shrink: 0;">
            <div>
                <h5 class="fw-bold mb-4">Admin Panel</h5>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'bg-secondary bg-opacity-25 rounded fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('admin.produk.*') ? 'bg-secondary bg-opacity-25 rounded fw-semibold' : '' }}" href="{{ route('admin.produk.index') }}">
                            Kelola Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('admin.berita.*') ? 'bg-secondary bg-opacity-25 rounded fw-semibold' : '' }}" href="{{ route('admin.berita.index') }}">
                            Kelola Berita/Promo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('admin.galeri.*') ? 'bg-secondary bg-opacity-25 rounded fw-semibold' : '' }}" href="{{ route('admin.galeri.index') }}">
                            Kelola Galeri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('admin.user.*') ? 'bg-secondary bg-opacity-25 rounded fw-semibold' : '' }}" href="{{ route('admin.user.index') }}">
                            Kelola User
                        </a>
                    </li>
                </ul>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-2">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </aside>

        <div class="flex-grow-1 p-4">
            <div class="bg-white p-3 rounded-3 shadow-sm mb-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Admin Dashboard</h5>
                <span class="text-muted">Halo, {{ session('auth_user_name', 'Admin') }}</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>