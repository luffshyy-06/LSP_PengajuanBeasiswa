@extends('layouts.applicant')

@section('title', 'Detail Pengumuman')
@section('page-heading', 'Detail Pengumuman')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.announcements.index') }}">Kembali ke pengumuman</a>
    <article class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.announcement-details')
        </div>
    </article>
@endsection
