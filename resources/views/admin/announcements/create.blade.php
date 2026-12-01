@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')
@section('page-heading', 'Tambah Pengumuman')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.announcements.index') }}">Kembali</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.announcements.store') }}">
                @csrf
                @include('admin.announcements.form')
                <button type="submit" class="btn btn-primary">Simpan pengumuman</button>
            </form>
        </div>
    </div>
@endsection
