@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@section('content')
    <div class="dashboard-intro">
        <div>
            <h1>Ringkasan Beasiswa LSP</h1>
            <p>Pantau pendaftaran, pengajuan, dan pembayaran yang perlu ditinjau.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('admin.dashboard.promotion.edit') }}">
                <i class="bi bi-camera-video" aria-hidden="true"></i> Kelola video promosi
            </a>
            <a class="btn btn-primary" href="{{ route('admin.scholarships.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah beasiswa
            </a>
        </div>
    </div>
    <div class="stat-grid">
        @foreach ([
            ['Pendaftar', $totalApplicants, 'people', 'admin.applicants.index', 'green'],
            ['Akun menunggu verifikasi', $pendingApplicants, 'person-check', 'admin.applicants.index', 'gold'],
            ['Beasiswa', $totalScholarships, 'mortarboard', 'admin.scholarships.index', 'green'],
            ['Pengajuan menunggu verifikasi', $pendingApplications, 'file-earmark-text', 'admin.applications.index', 'gold'],
            ['Pembayaran menunggu verifikasi', $pendingPayments, 'credit-card', 'admin.payments.index', 'gold'],
            ['Administrator', $totalAdmins, 'person-gear', null, 'neutral'],
        ] as [$label, $total, $icon, $destination, $tone])
            <x-stat-card :label="$label" :total="$total" :icon="$icon" :destination="$destination" :tone="$tone" />
        @endforeach
    </div>
@endsection
