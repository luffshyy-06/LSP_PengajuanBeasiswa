@extends('layouts.applicant')

@section('title', 'Pengumuman')
@section('page-heading', 'Pengumuman')

@section('content')
    <div class="row g-3">
        @forelse ($announcements as $announcement)
            <div class="col-lg-6">
                <article class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <p class="text-muted small mb-2">
                            {{ $announcement->scholarship?->name ?? 'Umum' }} · {{ $announcement->created_at->format('d/m/Y') }}
                        </p>
                        <h2 class="h5 text-break">
                            <a class="stretched-link text-decoration-none" href="{{ route('applicant.announcements.show', $announcement) }}">{{ $announcement->title }}</a>
                        </h2>
                        <p class="text-break mb-0">{{ \Illuminate\Support\Str::limit($announcement->body, 160) }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><p class="card card-body border-0 shadow-sm text-muted">Belum ada pengumuman.</p></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $announcements->links() }}</div>
@endsection
