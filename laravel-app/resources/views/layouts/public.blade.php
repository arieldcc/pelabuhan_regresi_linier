<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Prediksi Pelabuhan' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0d243d;
            --brand-blue: #1d5f91;
            --brand-sea: #63b3d3;
            --brand-sand: #efe8d8;
            --brand-orange: #f4a340;
            --brand-text: #19324b;
        }

        body {
            font-family: 'Figtree', sans-serif;
            color: var(--brand-text);
            background:
                radial-gradient(circle at top right, rgba(99, 179, 211, 0.18), transparent 35%),
                linear-gradient(180deg, #f6fbff 0%, #eef4f8 100%);
        }

        .navbar-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.88);
            border-bottom: 1px solid rgba(13, 36, 61, 0.08);
        }

        .hero-panel,
        .section-panel {
            border: 1px solid rgba(13, 36, 61, 0.08);
            box-shadow: 0 20px 50px rgba(13, 36, 61, 0.08);
        }

        .hero-panel {
            background:
                linear-gradient(135deg, rgba(13, 36, 61, 0.96), rgba(29, 95, 145, 0.92)),
                linear-gradient(45deg, rgba(244, 163, 64, 0.18), transparent);
            color: #fff;
            overflow: hidden;
            border-radius: 28px;
        }

        .hero-badge,
        .mini-chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .6rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: .92rem;
        }

        .mini-chip {
            background: rgba(13, 36, 61, 0.06);
            color: var(--brand-navy);
        }

        .section-panel {
            background: #fff;
            border-radius: 24px;
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(29, 95, 145, 0.1);
            color: var(--brand-blue);
            font-size: 1.25rem;
        }

        .text-brand {
            color: var(--brand-blue) !important;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand-blue), #2d7db3);
            color: #fff;
            border: none;
        }

        .btn-brand:hover {
            color: #fff;
            opacity: .95;
        }

        .btn-brand-outline {
            border: 1px solid rgba(29, 95, 145, 0.18);
            color: var(--brand-blue);
            background: #fff;
        }

        .text-soft {
            color: #5a7186;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold text-brand" href="{{ route('home') }}">
                <i class="bi bi-water me-2"></i>Sistem Prediksi Pelabuhan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profil') ? 'active fw-semibold' : '' }}" href="{{ route('profil') }}">Profil</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active fw-semibold' : '' }}" href="{{ route('register') }}">Register</a></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-brand px-4" href="{{ route('login') }}">Login</a></li>
                    @else
                        <li class="nav-item ms-lg-2"><a class="btn btn-brand px-4" href="{{ route('dashboard') }}">Masuk Panel</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4 py-lg-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-5">
        <div class="container text-center text-soft small">
            Sistem Prediksi Jumlah Bongkar dan Muat Barang Angkutan Laut Antar Pulau | Pelabuhan UPP Tilamuta Kelas III
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
