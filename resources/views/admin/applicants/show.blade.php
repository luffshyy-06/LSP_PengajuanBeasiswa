@extends('layouts.admin')

@section('title', 'Detail Pendaftar')
@section('page-heading', 'Detail Pendaftar')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.applicants.index') }}">Kembali ke pendaftar</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Data pendaftaran</h1>
            @include('partials.applicant-details')

            @if ($applicant->account_reviewed_at)
                <p class="text-muted small mb-0">
                    Verifikasi terakhir oleh {{ $applicant->reviewer?->username ?? '—' }}
                    pada {{ $applicant->account_reviewed_at->timezone(config('app.display_timezone'))->format('d/m/Y H:i T') }}.
                </p>
            @endif

            <hr>
            <x-decision-form :action="route('admin.applicants.verify', $applicant)" field="account_status" />
        </div>
    </div>
@endsection
