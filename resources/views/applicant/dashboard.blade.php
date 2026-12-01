@extends('layouts.applicant')

@section('title', 'Dashboard Pendaftar')
@section('page-heading', 'Dashboard Pendaftar')

@section('content')
    <div class="dashboard-intro">
        <div>
            <h1>Selamat datang, {{ auth()->user()->applicant->full_name }}!</h1>
            <p>Lihat pembaruan pengajuan beasiswa dan pembayaran Anda.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('applicant.scholarships.index') }}">
            Cari beasiswa <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="stat-grid">
        @foreach ([
            ['Beasiswa yang sedang dibuka', $availableScholarships, 'mortarboard', 'applicant.scholarships.index', 'green'],
            ['Pengajuan saya', $totalApplications, 'folder2-open', 'applicant.applications.index', 'neutral'],
            ['Pengajuan menunggu verifikasi', $pendingApplications, 'hourglass-split', 'applicant.applications.index', 'gold'],
            ['Pengajuan disetujui', $approvedApplications, 'check2-square', 'applicant.applications.index', 'green'],
            ['Konfirmasi pembayaran', $totalPayments, 'credit-card', 'applicant.payments.index', 'neutral'],
        ] as [$label, $total, $icon, $destination, $tone])
            <x-stat-card :label="$label" :total="$total" :icon="$icon" :destination="$destination" :tone="$tone" />
        @endforeach
    </div>
@endsection
