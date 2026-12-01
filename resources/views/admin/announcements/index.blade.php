@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('page-heading', 'Kelola Pengumuman')

@section('content')
    <a class="btn btn-primary mb-3" href="{{ route('admin.announcements.create') }}">Tambah pengumuman</a>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Judul</th><th scope="col">Beasiswa</th><th scope="col">Tanggal</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $announcement)
                        <tr>
                            <td>
                                <div class="admin-cover-cell">
                                    <x-cover-image :source="$announcement->coverUrl()" :fallback="asset('images/cover-pengumuman.jpg')" class="admin-cover-thumb" />
                                    <span class="fw-semibold text-break">{{ $announcement->title }}</span>
                                </div>
                            </td>
                            <td>{{ $announcement->scholarship?->name ?? 'Umum' }}</td>
                            <td>{{ $announcement->created_at->timezone(config('app.display_timezone'))->format('d/m/Y') }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.announcements.show', $announcement) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $announcements->links() }}</div>
@endsection
