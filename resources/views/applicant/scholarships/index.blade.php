@extends('layouts.applicant')

@section('title', 'Daftar Beasiswa')
@section('page-heading', 'Daftar Beasiswa')

@section('content')
    <div class="row g-3">
        @forelse ($scholarships as $scholarship)
            <div class="col-md-6 col-xl-4">
                <article class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column p-4">
                        <h2 class="h5 text-break">{{ $scholarship->name }}</h2>
                        <p class="small text-muted">{{ $scholarship->periode }}</p>
                        <p class="text-break">{{ \Illuminate\Support\Str::limit($scholarship->description ?? '', 130) }}</p>
                        <p class="small mb-3">Tutup {{ $scholarship->closes_at->format('d/m/Y H:i T') }}</p>
                        <div class="mt-auto">
                            <a class="btn btn-outline-primary" href="{{ route('applicant.scholarships.show', $scholarship) }}">Lihat beasiswa</a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <p class="card card-body border-0 shadow-sm text-muted">Saat ini belum ada beasiswa yang dibuka.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-3">{{ $scholarships->links() }}</div>
@endsection
