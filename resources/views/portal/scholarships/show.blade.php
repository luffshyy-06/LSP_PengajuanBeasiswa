@extends('layouts.site')

@section('title', $scholarship->name)

@section('page-content')
    <div class="portal-container portal-section">
        <div class="public-detail">
            <a class="back-link" href="{{ route('scholarships.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Semua beasiswa</a>
            <article class="reading-card">
                @include('partials.scholarship-details')

                <div class="mt-4">
                    @if (!$scholarship->isOpen())
                        @include('partials.scholarship-registration-notice')
                    @elseif (auth()->user()?->role !== 'admin')
                        <a class="btn btn-primary" href="{{ route('applicant.applications.create', $scholarship) }}">
                            {{ auth()->check() ? 'Ajukan Beasiswa' : 'Masuk untuk Mengajukan' }}
                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </article>
        </div>
    </div>
@endsection
