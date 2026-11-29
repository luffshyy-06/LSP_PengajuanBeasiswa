@extends('layouts.admin')

@section('title', 'Ubah Rekening Bank')
@section('page-heading', 'Ubah Rekening Bank')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.bank-accounts.index') }}">Kembali ke rekening bank</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.bank-accounts.update', $bankAccount) }}">
                @csrf
                @method('PUT')
                @include('admin.bank-accounts.form')
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </form>
            <hr>
            <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bankAccount) }}"
                  onsubmit="return confirm('Hapus rekening ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Hapus rekening</button>
            </form>
        </div>
    </div>
@endsection
