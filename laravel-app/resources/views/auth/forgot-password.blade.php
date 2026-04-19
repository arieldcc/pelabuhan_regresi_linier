@extends('layouts.auth', ['title' => 'Lupa Password | Sistem Prediksi Pelabuhan'])

@section('content')
    <div class="mb-4">
        <div class="small text-uppercase text-secondary mb-2">Reset Password</div>
        <h2 class="fw-bold mb-2">Pemulihan password</h2>
        <p class="text-secondary mb-0">Pemulihan akses dilakukan melalui identitas akun, pembaruan kata sandi, dan verifikasi aritmetika sederhana sebagai pengaman tambahan.</p>
    </div>

    <form method="POST" action="{{ route('password.reset.direct') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Username / Email</label>
            <input type="text" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" placeholder="Masukkan username atau email">
            @error('login') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Password Baru</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password baru">
                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
            </div>
        </div>

        <div class="mt-4 p-3 rounded-4 border bg-light">
            <div class="fw-semibold mb-2">Verifikasi Aritmetika</div>
            <div class="mb-3 fs-4">{{ $captcha['left'] }} + {{ $captcha['right'] }} = ?</div>
            <input type="number" name="captcha_answer" value="{{ old('captcha_answer') }}" class="form-control @error('captcha_answer') is-invalid @enderror" placeholder="Masukkan hasil penjumlahan">
            @error('captcha_answer') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="d-grid gap-3 mt-4">
            <button type="submit" class="btn btn-brand btn-lg">Perbarui password</button>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Kembali ke halaman masuk</a>
        </div>
    </form>
@endsection
