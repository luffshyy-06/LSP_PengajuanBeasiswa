@extends('layouts.site')

@section('title', $announcement->title)

@section('page-content')
    <div class="portal-container portal-section">
        <div class="public-detail">
            <a class="back-link" href="{{ route('announcements.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Semua pengumuman</a>
            <article class="reading-card">
                @include('partials.announcement-details')
            </article>
        </div>
    </div>
@endsection
