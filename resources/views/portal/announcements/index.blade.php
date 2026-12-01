@extends('layouts.site')

@section('title', 'Pengumuman')

@section('page-content')
    <section class="portal-section catalog-section">
        <div class="portal-container">
            <div class="catalog-heading">
                <h1>Pengumuman</h1>
                <p>Lihat informasi pendaftaran, jadwal, dan pembaruan program beasiswa.</p>
            </div>
            <div class="cover-grid">
                @forelse ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" />
                @empty
                    <p class="catalog-empty">Belum ada pengumuman.</p>
                @endforelse
            </div>
            <div class="catalog-pagination">{{ $announcements->links() }}</div>
        </div>
    </section>
@endsection
