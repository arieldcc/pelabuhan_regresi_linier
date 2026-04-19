<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? 'Panel Sistem Prediksi' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --panel-sidebar: #0f2237;
            --panel-sidebar-muted: #8ca5bc;
            --panel-sidebar-active: #1e6ca2;
            --panel-bg: #f3f7fb;
            --panel-card: #ffffff;
            --panel-text: #1b3248;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background: var(--panel-bg);
            color: var(--panel-text);
        }

        .panel-shell {
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background:
                linear-gradient(180deg, rgba(15, 34, 55, 0.98), rgba(19, 52, 84, 0.98));
            color: #fff;
        }

        .sidebar .nav-link {
            color: var(--panel-sidebar-muted);
            border-radius: 14px;
            padding: .9rem 1rem;
            display: flex;
            gap: .8rem;
            align-items: center;
            margin-bottom: .35rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(30, 108, 162, 0.28);
        }

        .content-area {
            min-width: 0;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 34, 55, 0.08);
        }

        .panel-card {
            background: var(--panel-card);
            border: 1px solid rgba(15, 34, 55, 0.06);
            border-radius: 22px;
            box-shadow: 0 16px 40px rgba(15, 34, 55, 0.06);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-fallback {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1d5f91, #63b3d3);
            color: #fff;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="d-flex panel-shell">
        <aside class="sidebar p-4 d-none d-lg-flex flex-column">
            <div class="mb-4">
                <div class="small text-uppercase text-white-50">Sistem Penelitian</div>
                <h4 class="fw-bold mt-2 mb-1">Prediksi Pelabuhan</h4>
                <div class="text-white-50 small">Pelabuhan UPP Tilamuta Kelas III</div>
            </div>

            <div class="small text-uppercase text-white-50 mb-3">Menu Navigasi</div>
            <nav class="nav flex-column">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
                    <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span>Pengguna</span></a>
                    <a href="{{ route('admin.dataset') }}" class="nav-link {{ request()->routeIs('admin.dataset') ? 'active' : '' }}"><i class="bi bi-database-fill"></i><span>Dataset</span></a>
                    <a href="{{ route('admin.training') }}" class="nav-link {{ request()->routeIs('admin.training') ? 'active' : '' }}"><i class="bi bi-diagram-3-fill"></i><span>Data Training</span></a>
                    <a href="{{ route('admin.prediction') }}" class="nav-link {{ request()->routeIs('admin.prediction') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i><span>Prediksi</span></a>
                    <a href="{{ route('admin.prediction-results') }}" class="nav-link {{ request()->routeIs('admin.prediction-results') ? 'active' : '' }}"><i class="bi bi-clipboard-data-fill"></i><span>Hasil Prediksi</span></a>
                    <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i class="bi bi-journal-richtext"></i><span>Laporan</span></a>
                @else
                    <a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
                    <a href="{{ route('pimpinan.summary-report') }}" class="nav-link {{ request()->routeIs('pimpinan.summary-report') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Ringkas</span></a>
                    <a href="{{ route('pimpinan.prediction-report') }}" class="nav-link {{ request()->routeIs('pimpinan.prediction-report') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i><span>Laporan Prediksi</span></a>
                @endif
            </nav>

            <div class="mt-auto panel-card p-3 text-dark">
                <div class="small text-uppercase text-secondary mb-2">Peran Pengguna</div>
                <div class="fw-semibold">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Pimpinan' }}</div>
                <div class="small text-secondary mt-1">Susunan navigasi disesuaikan dengan kewenangan pengguna yang sedang terautentikasi.</div>
            </div>
        </aside>

        <div class="content-area flex-grow-1">
            <header class="topbar py-3 px-3 px-lg-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-light border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                            <i class="bi bi-list fs-4"></i>
                        </button>
                        <div>
                            <h5 class="mb-1 fw-bold">{{ $pageTitle ?? 'Panel Sistem' }}</h5>
                            <div class="text-secondary small">{{ $pageDescription ?? 'Antarmuka panel sistem prediksi pelabuhan.' }}</div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light border-0 shadow-sm d-flex align-items-center gap-2 rounded-pill px-2 py-2" data-bs-toggle="dropdown">
                            @if (auth()->user()->photo_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->photo_path) }}" alt="Foto Profil" class="avatar">
                            @else
                                <span class="avatar-fallback">{{ auth()->user()->initials() }}</span>
                            @endif
                            <span class="d-none d-md-inline text-start pe-2">
                                <span class="d-block fw-semibold">{{ auth()->user()->username }}</span>
                                <span class="d-block small text-secondary">{{ auth()->user()->role }}</span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end border-0 shadow p-3" style="min-width: 280px;">
                            <div class="d-flex align-items-center gap-3">
                                @if (auth()->user()->photo_path)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->photo_path) }}" alt="Foto Profil" class="avatar">
                                @else
                                    <span class="avatar-fallback">{{ auth()->user()->initials() }}</span>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                    <div class="small text-secondary">{{ auth()->user()->username }}</div>
                                    <div class="small text-secondary">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                            <hr>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100 rounded-pill">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-3 p-lg-4">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <div class="offcanvas offcanvas-start text-bg-dark d-lg-none" tabindex="-1" id="mobileSidebar" style="background: linear-gradient(180deg, rgba(15, 34, 55, 0.98), rgba(19, 52, 84, 0.98));">
        <div class="offcanvas-header">
            <div>
                <div class="small text-uppercase text-white-50">Navigasi Panel</div>
                <div class="fw-bold">Prediksi Pelabuhan</div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="nav flex-column">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
                    <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span>Pengguna</span></a>
                    <a href="{{ route('admin.dataset') }}" class="nav-link {{ request()->routeIs('admin.dataset') ? 'active' : '' }}"><i class="bi bi-database-fill"></i><span>Dataset</span></a>
                    <a href="{{ route('admin.training') }}" class="nav-link {{ request()->routeIs('admin.training') ? 'active' : '' }}"><i class="bi bi-diagram-3-fill"></i><span>Data Training</span></a>
                    <a href="{{ route('admin.prediction') }}" class="nav-link {{ request()->routeIs('admin.prediction') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i><span>Prediksi</span></a>
                    <a href="{{ route('admin.prediction-results') }}" class="nav-link {{ request()->routeIs('admin.prediction-results') ? 'active' : '' }}"><i class="bi bi-clipboard-data-fill"></i><span>Hasil Prediksi</span></a>
                    <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i class="bi bi-journal-richtext"></i><span>Laporan</span></a>
                @else
                    <a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
                    <a href="{{ route('pimpinan.summary-report') }}" class="nav-link {{ request()->routeIs('pimpinan.summary-report') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Ringkas</span></a>
                    <a href="{{ route('pimpinan.prediction-report') }}" class="nav-link {{ request()->routeIs('pimpinan.prediction-report') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i><span>Laporan Prediksi</span></a>
                @endif
            </nav>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
