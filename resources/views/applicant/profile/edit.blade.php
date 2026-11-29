@extends('layouts.applicant')

@section('title', 'Ubah Profil')
@section('page-heading', 'Ubah Profil')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.profile.index') }}">Kembali ke profil</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('applicant.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="full_name">Nama lengkap</label>
                        <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $applicant->full_name) }}" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gender">Jenis kelamin</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="male" @selected(old('gender', $applicant->gender) === 'male')>Laki-laki</option>
                            <option value="female" @selected(old('gender', $applicant->gender) === 'female')>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nik_nisn">NIK / NISN</label>
                        <input class="form-control" id="nik_nisn" name="nik_nisn" inputmode="numeric"
                               value="{{ old('nik_nisn', $applicant->nik_nisn) }}" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Telepon</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone', $applicant->phone) }}" maxlength="20" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="4" maxlength="16000" required>{{ old('address', $applicant->address) }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan profil</button>
            </form>
        </div>
    </div>
@endsection
