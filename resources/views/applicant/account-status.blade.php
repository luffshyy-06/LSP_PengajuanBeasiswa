
@extends('layouts.applicant')

@section('title', 'Status Verifikasi Akun')
@section('page-heading', 'Status Verifikasi Akun')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">Status Pendaftaran Akun</h4>

            <p class="text-muted">
                Halo, {{ $applicant->full_name }}.
                Berikut adalah status verifikasi akun Anda.
            </p>

            @if($applicant->account_status === 'pending')
                <div class="alert alert-warning">
                    <i class="bi bi-clock-history me-2"></i>
                    Akun Anda masih menunggu verifikasi Admin.
                </div>
            @elseif($applicant->account_status === 'rejected')
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle me-2"></i>
                    Mohon maaf, pendaftaran akun Anda ditolak.
                    Silakan hubungi pihak pengelola untuk informasi lebih lanjut.
                </div>
            @else
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    Akun Anda telah disetujui. Silakan menuju dashboard.
                </div>

                <a href="{{ route('applicant.dashboard') }}"
                   class="btn btn-primary">
                    Masuk Dashboard
                </a>
            @endif

            @if ($applicant->account_reviewed_at)
                <p class="text-muted small mt-3 mb-0">
                    Ditinjau pada {{ $applicant->account_reviewed_at->timezone(config('app.display_timezone'))->format('d/m/Y H:i T') }}.
                </p>
            @endif

        </div>
    </div>

@endsection
