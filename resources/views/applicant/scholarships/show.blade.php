@extends('layouts.applicant')

@section('title', 'Detail Beasiswa')
@section('page-heading', 'Detail Beasiswa')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.scholarships.index') }}">Kembali ke daftar beasiswa</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.scholarship-details')

            <div class="mt-4">
                @if ($application)
                    <a class="btn btn-primary" href="{{ route('applicant.applications.show', $application) }}">Lihat pengajuan saya</a>
                @elseif ($scholarship->isOpen())
                    <a class="btn btn-primary" href="{{ route('applicant.applications.create', $scholarship) }}">Ajukan beasiswa</a>
                @else
                    <p class="alert alert-secondary mb-0">Pendaftaran sedang di luar jadwal.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
