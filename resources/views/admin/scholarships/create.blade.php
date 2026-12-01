@extends('layouts.admin')

@section('title', 'Tambah Beasiswa')
@section('page-heading', 'Tambah Beasiswa')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.scholarships.index') }}">Kembali</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.scholarships.store') }}">
                @csrf
                @include('admin.scholarships.form')
                <button type="submit" class="btn btn-primary">Simpan beasiswa</button>
            </form>
        </div>
    </div>
@endsection
