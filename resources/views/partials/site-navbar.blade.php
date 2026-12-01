<header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="portal-container">
            @include('partials.brand')

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-navigation"
                    aria-controls="public-navigation" aria-expanded="false" aria-label="Buka navigasi">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

            <div class="collapse navbar-collapse" id="public-navigation">
                <ul class="navbar-nav public-links">
                    @foreach (['home' => 'Beranda', 'scholarships.index' => 'Daftar Beasiswa', 'announcements.index' => 'Pengumuman'] as $destination => $label)
                        @php($active = request()->routeIs($destination, str_replace('.index', '.show', $destination)))
                        <li class="nav-item">
                            <a class="nav-link @if ($active) active @endif" href="{{ route($destination) }}"
                               @if ($active) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
                <div class="public-account">
                    @auth
                        <a class="btn btn-primary" href="{{ route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'applicant.dashboard') }}">
                            Dashboard <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <a class="btn btn-link" href="{{ route('register') }}">Daftar akun</a>
                        <a class="btn btn-primary" href="{{ route('login') }}">Masuk <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
