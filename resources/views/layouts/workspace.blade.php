@extends('layouts.base')

@section('body-class', 'workspace-page')

@section('body')
    @php
        $adminWorkspace = $workspaceRole === 'admin';
        $user = auth()->user();
        $workspaceLabel = $adminWorkspace ? 'Administrator' : 'Pendaftar';
        $links = $adminWorkspace ? [
            ['admin.dashboard', 'admin.dashboard', 'grid-1x2', 'Dashboard'],
            ['admin.applicants.index', 'admin.applicants.*', 'people', 'Verifikasi Pendaftar'],
            ['admin.scholarships.index', 'admin.scholarships.*', 'mortarboard', 'Beasiswa'],
            ['admin.applications.index', 'admin.applications.*', 'file-earmark-text', 'Pengajuan Beasiswa'],
            ['admin.payments.index', 'admin.payments.*', 'credit-card', 'Pembayaran'],
            ['admin.bank-accounts.index', 'admin.bank-accounts.*', 'bank', 'Rekening Bank'],
            ['admin.announcements.index', 'admin.announcements.*', 'megaphone', 'Pengumuman'],
        ] : [
            ['applicant.dashboard', 'applicant.dashboard', 'grid-1x2', 'Dashboard'],
            ['applicant.scholarships.index', 'applicant.scholarships.*', 'mortarboard', 'Daftar Beasiswa'],
            ['applicant.applications.index', 'applicant.applications.*', 'file-earmark-text', 'Pengajuan Saya'],
            ['applicant.payments.index', 'applicant.payments.*', 'credit-card', 'Pembayaran'],
            ['applicant.announcements.index', 'applicant.announcements.*', 'megaphone', 'Pengumuman'],
            ['applicant.profile.index', 'applicant.profile.*', 'person', 'Profil Saya'],
        ];
        if (!$adminWorkspace && $user->applicant?->account_status !== 'approved') {
            $links = [['applicant.account-status', 'applicant.account-status', 'person-check', 'Status Verifikasi Akun']];
        }
    @endphp

    <div class="workspace">
        <aside class="offcanvas-lg offcanvas-start workspace-sidebar" id="workspace-sidebar" tabindex="-1"
               aria-labelledby="workspace-menu-title">
            <div class="workspace-brand">
                @include('partials.brand')
                <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#workspace-sidebar"
                        type="button" aria-label="Tutup menu"></button>
            </div>
            <nav class="workspace-nav" aria-label="Menu {{ $workspaceLabel }}">
                <div id="workspace-menu-title" class="workspace-menu-title">{{ $workspaceLabel }}</div>
                @foreach ($links as [$destination, $pattern, $icon, $label])
                    <a class="workspace-link @if (request()->routeIs($pattern)) active @endif" href="{{ route($destination) }}"
                       @if (request()->routeIs($pattern)) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ $label }}
                    </a>
                @endforeach
            </nav>
            <a class="workspace-link workspace-public" href="{{ route('home') }}">
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i> Lihat beranda
            </a>
        </aside>

        <div class="workspace-body">
            <header class="workspace-header">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#workspace-sidebar" aria-controls="workspace-sidebar" aria-label="Buka menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <span class="workspace-heading">@yield('page-heading', 'Dashboard')</span>
                <div class="dropdown workspace-user">
                    <button class="btn workspace-user-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="workspace-avatar"><i class="bi bi-person" aria-hidden="true"></i></span>
                        <span class="workspace-username">{{ $user->username }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted">{{ $workspaceLabel }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main id="main-content" class="workspace-content">
                <x-form-errors />
                @yield('content')
            </main>
            @include('partials.site-footer', ['compact' => true])
        </div>
    </div>
@endsection
