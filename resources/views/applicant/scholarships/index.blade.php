@extends('layouts.applicant')

@section('title', $showClosed ? 'Beasiswa Ditutup' : 'Daftar Beasiswa')
@section('page-heading', 'Daftar Beasiswa')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3 mb-4">
        <div class="catalog-heading workspace-catalog-heading mb-0">
            <h1>{{ $showClosed ? 'Beasiswa Ditutup' : 'Daftar Beasiswa' }}</h1>
            <p>{{ $showClosed
                ? 'Lihat detail periode sebelumnya untuk menyiapkan persyaratan.'
                : 'Lihat program yang sedang atau akan dibuka dan cek jadwal pendaftarannya.' }}</p>
        </div>
        <a class="btn btn-outline-primary flex-shrink-0 ms-auto"
           href="{{ route('applicant.scholarships.index', $showClosed ? [] : ['status' => 'closed']) }}">
            <i class="bi {{ $showClosed ? 'bi-arrow-left' : 'bi-archive' }} me-1" aria-hidden="true"></i>
            {{ $showClosed ? 'Kembali ke Daftar Beasiswa' : 'Beasiswa Ditutup' }}
        </a>
    </div>
    <div class="cover-grid">
        @forelse ($scholarships as $scholarship)
            @php($application = $scholarship->applications->first())
            <x-scholarship-card :scholarship="$scholarship" detail-route="applicant.scholarships.show"
                                :application-url="$application ? route('applicant.applications.show', $application) : null"
                                :archived="$showClosed" />
        @empty
            <p class="catalog-empty">{{ $showClosed
                ? 'Belum ada beasiswa yang pendaftarannya ditutup.'
                : 'Belum ada beasiswa yang sedang atau akan dibuka.' }}</p>
        @endforelse
    </div>
    <div class="catalog-pagination">{{ $scholarships->links() }}</div>
@endsection
