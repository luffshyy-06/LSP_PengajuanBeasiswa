@extends('layouts.applicant')

@section('title', 'Dashboard Pendaftar')
@section('page-heading', 'Dashboard Pendaftar')

@section('content')
    <h1 class="h4 fw-bold mb-4">Selamat datang, {{ Auth::user()->applicant->full_name }}!</h1>
    <div class="row g-3">
        @foreach ([
            ['Beasiswa yang sedang dibuka', $availableScholarships, 'applicant.scholarships.index'],
            ['Pengajuan saya', $totalApplications, 'applicant.applications.index'],
            ['Pengajuan menunggu verifikasi', $pendingApplications, 'applicant.applications.index'],
            ['Pengajuan disetujui', $approvedApplications, 'applicant.applications.index'],
            ['Konfirmasi pembayaran', $totalPayments, 'applicant.payments.index'],
        ] as [$label, $total, $destination])
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <a class="stretched-link text-decoration-none" href="{{ route($destination) }}">{{ $label }}</a>
                        <p class="fs-3 fw-semibold mb-0">{{ $total }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
