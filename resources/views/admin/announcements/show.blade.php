@extends('layouts.admin')

@section('title', 'Detail Pengumuman')
@section('page-heading', 'Detail Pengumuman')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.announcements.index') }}">Kembali ke pengumuman</a>
    <article class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.announcement-details')
            <p class="small text-muted mt-3">Dibuat oleh {{ $announcement->creator->username }}</p>

            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-primary" href="{{ route('admin.announcements.edit', $announcement) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                      onsubmit="return confirm('Hapus pengumuman ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                </form>
            </div>
        </div>
    </article>
@endsection
