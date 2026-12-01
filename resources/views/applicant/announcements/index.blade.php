@extends('layouts.applicant')

@section('title', 'Pengumuman')
@section('page-heading', 'Pengumuman')

@section('content')
    <div class="catalog-heading workspace-catalog-heading">
        <h1>Pengumuman</h1>
        <p>Lihat informasi pendaftaran, jadwal, dan pembaruan program beasiswa.</p>
    </div>
    <div class="cover-grid">
        @forelse ($announcements as $announcement)
            <x-announcement-card :announcement="$announcement" detail-route="applicant.announcements.show" />
        @empty
            <p class="catalog-empty">Belum ada pengumuman.</p>
        @endforelse
    </div>
    <div class="catalog-pagination">{{ $announcements->links() }}</div>
@endsection
