
@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')

    <h1 class="auth-title">Pendaftaran akun</h1>
    <p class="text-muted text-center mb-4">
        Silakan lengkapi data untuk membuat akun
    </p>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <h6 class="fw-bold mb-3">Informasi Akun</h6>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input
                type="text"
                name="username" id="username"
                value="{{ old('username') }}"
                class="form-control @error('username') is-invalid @enderror"
                placeholder="Masukkan username"
                required
            >
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                name="email" id="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Masukkan email"
                required
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation" id="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                >
            </div>
        </div>

        <hr class="my-4">

        <h6 class="fw-bold mb-3">Informasi Pendaftar</h6>

        <div class="mb-3">
            <label for="full_name" class="form-label">Nama Lengkap</label>
            <input
                type="text"
                name="full_name" id="full_name"
                value="{{ old('full_name') }}"
                class="form-control @error('full_name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap"
                required
            >
            @error('full_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Jenis Kelamin</label>
            <select
                name="gender" id="gender"
                class="form-select @error('gender') is-invalid @enderror"
                required
            >
                <option value="">Pilih jenis kelamin</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nik_nisn" class="form-label">NIK/NISN</label>
            <input
                type="text"
                name="nik_nisn" id="nik_nisn"
                value="{{ old('nik_nisn') }}"
                class="form-control @error('nik_nisn') is-invalid @enderror"
                placeholder="Masukkan NIK/NISN"
                required
            >
            @error('nik_nisn')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Nomor Telepon</label>
            <input
                type="text"
                name="phone" id="phone"
                value="{{ old('phone') }}"
                class="form-control @error('phone') is-invalid @enderror"
                placeholder="Contoh: 081234567890"
                required
            >
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea
                name="address" id="address"
                rows="3"
                class="form-control @error('address') is-invalid @enderror"
                placeholder="Masukkan alamat lengkap"
                required
            >{{ old('address') }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>
                Daftar Akun
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <span class="text-muted">Sudah memiliki akun?</span>
        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
            Login
        </a>
    </div>

@endsection
 