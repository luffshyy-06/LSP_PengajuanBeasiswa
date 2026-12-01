@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')
@section('page-heading', 'Ubah Pengumuman')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.announcements.show', $announcement) }}">Kembali</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.announcements.update', $announcement) }}">
                @csrf
                @method('PUT')
                @include('admin.announcements.form')
                <button type="submit" class="btn btn-primary">Simpan pengumuman</button>
            </form>
        </div>
    </div>
@endsection
