@extends('layouts.admin')

@section('title', 'Video Promosi')
@section('page-heading', 'Video Promosi')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Video promosi Beranda</h1>
            @if ($promotion->video_path)
                <p class="text-muted">Video sedang tampil di Beranda. Pilih berkas baru untuk menggantinya.</p>
            @endif

            <form method="POST" action="{{ route('admin.dashboard.promotion.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" for="title">Judul video</label>
                    <input class="form-control" id="title" name="title" maxlength="150" required
                           value="{{ old('title', $promotion->title ?? 'Video Promosi Beasiswa') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label" for="video">Berkas video</label>
                    <input class="form-control" id="video" name="video" type="file"
                           accept="video/mp4,video/webm,.mp4,.webm" aria-describedby="promotion-video-help"
                           @required(!$promotion->video_path)>
                    <div class="form-text" id="promotion-video-help">MP4 (H.264) atau WebM, maksimum 30 MB.</div>
                </div>

                <button class="btn btn-primary" type="submit">Simpan video promosi</button>
            </form>

            @if ($promotion->video_path)
                <hr>
                <form method="POST" action="{{ route('admin.dashboard.promotion.destroy') }}"
                      onsubmit="return confirm('Hapus video promosi dari Beranda?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger" type="submit">Hapus video</button>
                </form>
            @endif
        </div>
    </div>
@endsection
