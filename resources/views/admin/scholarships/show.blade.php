@extends('layouts.admin')

@section('title', 'Detail Beasiswa')
@section('page-heading', 'Detail Beasiswa')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.scholarships.index') }}">Kembali ke beasiswa</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.scholarship-details')
            <p class="small text-muted mt-3">Dibuat oleh {{ $scholarship->creator->username }} · {{ $scholarship->applications_count }} pengajuan</p>

            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-primary" href="{{ route('admin.scholarships.edit', $scholarship) }}">Ubah</a>
                @if (!$scholarship->applications_count)
                    <form action="{{ route('admin.scholarships.destroy', $scholarship) }}" method="POST"
                          onsubmit="return confirm('Hapus beasiswa ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
