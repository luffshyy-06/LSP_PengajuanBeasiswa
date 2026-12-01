@extends('layouts.site')

@section('page-content')
    <section class="auth-section">
        <div class="portal-container">
            <div class="auth-card @if (request()->routeIs('register')) auth-card-wide @endif">
                @yield('content')
            </div>
        </div>
    </section>
@endsection
