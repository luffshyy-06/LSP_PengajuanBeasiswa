
@extends('layouts.auth')

@section('title', 'Login')

@section('content')

    <h4 class="fw-bold text-center mb-1">Selamat Datang</h4>
    <p class="text-muted text-center mb-4">
        Silakan login untuk melanjutkan
    </p>

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
                autofocus
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                Login
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <span class="text-muted">Belum memiliki akun?</span>
        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">
            Daftar sekarang
        </a>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="text-muted small text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

@endsection
