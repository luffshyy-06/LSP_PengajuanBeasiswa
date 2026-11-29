@extends('layouts.admin')

@section('title', 'Tambah Rekening Bank')
@section('page-heading', 'Tambah Rekening Bank')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.bank-accounts.index') }}">Kembali ke rekening bank</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.bank-accounts.store') }}">
                @csrf
                @include('admin.bank-accounts.form')
                <button type="submit" class="btn btn-primary">Simpan rekening</button>
            </form>
        </div>
    </div>
@endsection
