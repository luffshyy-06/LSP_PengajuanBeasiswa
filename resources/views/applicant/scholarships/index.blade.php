@extends('layouts.applicant')

@section('title', 'Daftar Beasiswa')
@section('page-heading', 'Daftar Beasiswa')

@section('content')
    <div class="catalog-heading workspace-catalog-heading">
        <h1>Daftar Beasiswa</h1>
        <p>Lihat program yang sedang atau akan dibuka dan cek jadwal pendaftarannya.</p>
    </div>
    <div class="cover-grid">
        @forelse ($scholarships as $scholarship)
            <x-scholarship-card :scholarship="$scholarship" detail-route="applicant.scholarships.show" />
        @empty
            <p class="catalog-empty">Belum ada beasiswa yang sedang atau akan dibuka.</p>
        @endforelse
    </div>
    <div class="catalog-pagination">{{ $scholarships->links() }}</div>
@endsection
