<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Autentikasi Sistem Prediksi' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-navy: #0d243d;
            --brand-blue: #1d5f91;
            --brand-orange: #f4a340;
            --brand-sea: #63b3d3;
        }

        body {
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(244, 163, 64, 0.18), transparent 25%),
                radial-gradient(circle at bottom right, rgba(99, 179, 211, 0.22), transparent 30%),
                linear-gradient(145deg, #081625 0%, #12314f 45%, #1d5f91 100%);
            color: #19324b;
        }

        .auth-wrapper {
            min-height: 100vh;
        }

        .auth-card {
            border: none;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.18);
        }

        .auth-brand {
            background:
                linear-gradient(160deg, rgba(13, 36, 61, 0.97), rgba(29, 95, 145, 0.93)),
                linear-gradient(45deg, rgba(244, 163, 64, 0.12), transparent);
            color: #fff;
        }

        .metric-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;
        }

        .auth-form {
            background: rgba(255, 255, 255, 0.97);
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand-blue), #2f85c1);
            color: #fff;
            border: none;
        }

        .btn-brand:hover {
            color: #fff;
            opacity: .96;
        }

        .input-group-text {
            background: #f4f7fb;
            border-right: 0;
        }

        .form-control, .form-select {
            border-left: 0;
            background: #f4f7fb;
        }

        .form-control:focus, .form-select:focus {
            background: #fff;
            box-shadow: 0 0 0 .25rem rgba(29, 95, 145, .12);
        }
    </style>
</head>
<body>
    <div class="container auth-wrapper d-flex align-items-center py-4">
        <div class="card auth-card w-100">
            <div class="row g-0">
                <div class="col-lg-5 auth-brand p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <a href="{{ route('home') }}" class="text-decoration-none text-white fw-bold">
                            <i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Landing Page
                        </a>
                        <div class="mt-5">
                            <span class="badge rounded-pill text-bg-light text-dark px-3 py-2">Pelabuhan UPP Tilamuta Kelas III</span>
                            <h1 class="display-6 fw-bold mt-4 mb-3">Sistem Prediksi Bongkar dan Muat Berbasis Regresi Linier Berganda</h1>
                            <p class="mb-4 text-white-50">
                                Antarmuka autentikasi dirancang sebagai gerbang akses menuju sistem penelitian, sehingga identitas objek kajian dan fungsi ilmiahnya tetap terbaca sejak awal penggunaan.
                            </p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="metric-box p-3 h-100">
                                <div class="small text-white-50">Objek Penelitian</div>
                                <div class="fw-semibold mt-2">Aktivitas Pelabuhan Antar Pulau</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="metric-box p-3 h-100">
                                <div class="small text-white-50">Ruang Analisis</div>
                                <div class="fw-semibold mt-2">Data Aktual, Prediksi, dan Laporan</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 auth-form p-4 p-lg-5">
                    @if (session('success'))
                        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
