@extends('layouts.admin')

@section('title', 'Kelola Beasiswa')
@section('page-heading', 'Kelola Beasiswa')

@section('content')
    <a class="btn btn-primary mb-3" href="{{ route('admin.scholarships.create') }}">Tambah beasiswa</a>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Beasiswa</th><th scope="col">Periode</th><th scope="col">Jadwal pendaftaran (WIB)</th><th scope="col">Biaya</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($scholarships as $scholarship)
                        <tr>
                            <td>
                                <div class="admin-cover-cell">
                                    <x-cover-image :source="$scholarship->coverUrl()" :fallback="asset('images/cover-beasiswa.jpg')" class="admin-cover-thumb" />
                                    <span class="fw-semibold text-break">{{ $scholarship->name }}</span>
                                </div>
                            </td>
                            <td>{{ $scholarship->periode }}</td>
                            <td>{{ $scholarship->opens_at->timezone(config('app.display_timezone'))->format('d/m/Y H:i') }} – {{ $scholarship->closes_at->timezone(config('app.display_timezone'))->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($scholarship->fee_amount, 2, ',', '.') }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.scholarships.show', $scholarship) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada beasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $scholarships->links() }}</div>
@endsection
