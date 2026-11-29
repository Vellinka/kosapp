<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'KosApp') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f5;
            min-height: 100vh;
        }
        .btn-kos-solid {
            background-color: #1b4d24;
            color: #ffffff;
            border-radius: 10px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .btn-kos-solid:hover {
            background-color: #143b1b;
            color: #ffffff;
        }
        .btn-kos-solid:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-house-door-fill" style="color: #1b4d24;"></i>
                <span>KosApp</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <span class="text-muted small me-2">Halo, <strong>{{ auth()->user()->name }}</strong></span>

                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary bg-white text-dark px-3 py-2 small fw-semibold rounded-3">
                                Dashboard Admin
                            </a>
                            <a href="{{ route('admin.kosts.index') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                                Kelola Lokasi Kost
                            </a>
                        @elseif (auth()->user()->role === 'penghuni')
                            <a href="{{ route('penghuni.dashboard') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                                Dashboard Penghuni
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger px-3 py-2 small fw-semibold rounded-3">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary bg-white text-dark px-3 py-2 small fw-semibold rounded-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-kos-solid px-3 py-2 small text-decoration-none">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>