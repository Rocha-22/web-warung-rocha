<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="api-token" content="{{ session('api_token') }}">
    <title>@yield('title', 'Admin Dashboard') - Warung Rocha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        const API_TOKEN = "{{ session('api_token') }}";
        console.log("API Token : ", API_TOKEN);
    </script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .admin-sidebar {
            width: 250px;
            background-color: #343a40;
            color: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
            z-index: 1030;
        }

        .admin-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .admin-sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            margin: 0 10px;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: #495057;
            color: #fff;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                overflow-y: visible;
            }

            .admin-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="admin-sidebar shadow">
        <div>
            <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">Admin Panel</h4>
            <ul class="nav flex-column mt-2 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}">Kelola Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">Kelola Berita/Promo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">Kelola Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">Kelola User</a>
                </li>
            </ul>
        </div>
        <div class="p-3 border-top border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <!-- Konten Utama Admin -->
    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom bg-white rounded shadow-sm p-3">
            <h3 class="fw-bold mb-0">Admin Dashboard</h3>
            <span class="text-muted fw-semibold">Halo, {{ session('auth_user_name') ?? Auth::user()?->name ?? 'Pengunjung' }}</span>
        </div>

        @yield('content')
    </div>

    <script>
        @if(session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if(session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    @stack('scripts')
</body>

</html>