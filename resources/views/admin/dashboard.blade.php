@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')
    <h1 class="h4 fw-bold mb-4">Ringkasan Beasiswa LSP</h1>
    <div class="row g-3">
        @foreach ([
            ['Pendaftar', $totalApplicants, 'admin.applicants.index'],
            ['Akun menunggu verifikasi', $pendingApplicants, 'admin.applicants.index'],
            ['Beasiswa', $totalScholarships, 'admin.scholarships.index'],
            ['Pengajuan menunggu verifikasi', $pendingApplications, 'admin.applications.index'],
            ['Pembayaran menunggu verifikasi', $pendingPayments, 'admin.payments.index'],
            ['Administrator', $totalAdmins, null],
        ] as [$label, $total, $destination])
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        @if ($destination)
                            <a class="stretched-link text-decoration-none" href="{{ route($destination) }}">{{ $label }}</a>
                        @else
                            <span>{{ $label }}</span>
                        @endif
                        <p class="fs-3 fw-semibold mb-0">{{ $total }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
