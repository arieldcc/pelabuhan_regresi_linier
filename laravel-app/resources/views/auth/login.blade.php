@extends('layouts.auth', ['title' => 'Login | Sistem Prediksi Pelabuhan'])

@section('content')
    <div class="mb-4">
        <div class="small text-uppercase text-secondary mb-2">Login Panel</div>
        <h2 class="fw-bold mb-2">Akses ke sistem</h2>
        <p class="text-secondary mb-0">Autentikasi dilakukan melalui username atau email serta kata sandi agar hak akses pengguna dapat diidentifikasi secara tepat.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Username / Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                <input type="text" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" placeholder="Masukkan username atau email">
            </div>
            @error('login') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
            </div>
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                <label class="form-check-label" for="remember">Pertahankan sesi</label>
            </div>
            <a href="{{ route('password.request') }}" class="text-decoration-none">Pemulihan password</a>
        </div>

        <button type="submit" class="btn btn-brand btn-lg w-100 mb-3">Masuk</button>
        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg w-100">Registrasi akun</a>
    </form>
@endsection
