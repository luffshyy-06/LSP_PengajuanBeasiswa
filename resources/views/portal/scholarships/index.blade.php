@extends('layouts.site')

@section('title', 'Daftar Beasiswa')

@section('page-content')
    <section class="portal-section catalog-section">
        <div class="portal-container">
            <div class="catalog-heading">
                <h1>Daftar Beasiswa</h1>
                <p>Lihat program yang sedang atau akan dibuka dan cek jadwal pendaftarannya.</p>
            </div>
            <div class="cover-grid">
                @forelse ($scholarships as $scholarship)
                    <x-scholarship-card :scholarship="$scholarship" />
                @empty
                    <p class="catalog-empty">Belum ada beasiswa yang sedang atau akan dibuka.</p>
                @endforelse
            </div>
            <div class="catalog-pagination">{{ $scholarships->links() }}</div>
        </div>
    </section>
@endsection
