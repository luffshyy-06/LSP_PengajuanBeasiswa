
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Applicant') - Beasiswa LSP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 260px;
            background: #172554;
            color: white;
        }

        .brand {
            padding: 24px 20px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #2563eb;
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            min-height: 100vh;
        }

        .top-navbar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        @media (min-width: 992px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1030;
                overflow-y: auto;
            }

            .main-content {
                margin-left: 260px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <div class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="applicantSidebar">

        <div class="brand">
            <i class="bi bi-mortarboard-fill me-2"></i>
            Beasiswa LSP
        </div>

        <div class="p-3">
            <small class="text-uppercase text-white-50">Menu Applicant</small>

            <ul class="nav flex-column mt-3">
                @if (Auth::user()->applicant?->account_status === 'approved')
                <li class="nav-item">
                    <a href="{{ route('applicant.dashboard') }}"
                       class="nav-link {{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('applicant.scholarships.index') }}"
                       class="nav-link {{ request()->routeIs('applicant.scholarships.*') ? 'active' : '' }}">
                        <i class="bi bi-award"></i> Daftar Beasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('applicant.applications.index') }}"
                       class="nav-link {{ request()->routeIs('applicant.applications.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> Pengajuan Saya
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('applicant.payments.index') }}"
                       class="nav-link {{ request()->routeIs('applicant.payments.*') ? 'active' : '' }}">
                        <i class="bi bi-credit-card"></i> Pembayaran
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('applicant.announcements.index') }}"
                       class="nav-link {{ request()->routeIs('applicant.announcements.*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone"></i> Pengumuman
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('applicant.profile.index') }}"
                       class="nav-link {{ request()->routeIs('applicant.profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person"></i> Profil Saya
                    </a>
                </li>

                @else
                    <li class="nav-item">
                        <a href="{{ route('applicant.account-status') }}" class="nav-link active" aria-current="page">
                            <i class="bi bi-person-check"></i> Status Verifikasi Akun
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <nav class="navbar top-navbar px-3 px-lg-4 py-3 sticky-top">

            <button class="btn btn-outline-primary d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#applicantSidebar"
                    aria-controls="applicantSidebar" aria-label="Buka menu pendaftar">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-brand ms-2 mb-0 fw-semibold">
                @yield('page-heading', 'Dashboard')
            </span>

            <div class="dropdown ms-auto">
                <button class="btn btn-light dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->username }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text text-muted">
                            Applicant
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="container-fluid p-3 p-lg-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <x-form-errors />

            @yield('content')

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
