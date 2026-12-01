@extends('layouts.base')

@section('body-class', 'site-body')

@section('body')
    @include('partials.site-navbar')
    <main id="main-content" class="site-main">
        @yield('page-content')
    </main>
    @include('partials.site-footer')
@endsection
