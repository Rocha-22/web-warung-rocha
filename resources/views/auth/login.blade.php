<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Warung Sembako Rocha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            position: relative;
            background-image: url("{{ asset('images/banner-sembako.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        body.login-page::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 0;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
        }

        @keyframes shakeCard {
            0%, 100% { transform: translateX(0); }
            15%, 45%, 75% { transform: translateX(-8px); }
            30%, 60%, 90% { transform: translateX(8px); }
        }

        .shake-card {
            animation: shakeCard 0.45s ease-in-out;
        }
    </style>
</head>

<body class="login-page">
    <div class="card border-0 shadow-lg rounded-4 login-card p-4 {{ (session('error') || $errors->any()) ? 'shake-card' : '' }}">
        <div class="card-body">
            <div class="text-center">
                <h3 class="fw-bold text-success mb-1">Login Admin</h3>
                <p class="text-muted small mb-4">Warung Sembako Rocha</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'admin@warungrocha.id') }}" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                    Masuk ke Admin Panel
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ url('/') }}" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16">
                        <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/>
                        <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293z"/>
                    </svg>
                    Kembali ke Home
                </a>
            </div>

            <hr class="my-3">

            <div class="text-center small text-muted">
                <div>Email : <span class="fw-semibold text-dark">admin@warungrocha.id</span></div>
                <div>Kata Sandi : <span class="fw-semibold text-dark">AdminWarung123</span></div>
                <div class="mt-1">Rekayasa Web | SI UNPAM</div>
            </div>
        </div>
    </div>

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        toastr.options = {
            positionClass: "toast-top-right",
            timeOut: 3500
        };

        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif

        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        @endif
    </script>
</body>

</html>