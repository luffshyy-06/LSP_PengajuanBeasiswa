@extends('layouts.applicant')

@section('title', 'Pengajuan Saya')
@section('page-heading', 'Pengajuan Saya')

@section('content')
    <a class="btn btn-primary mb-3" href="{{ route('applicant.scholarships.index') }}">Lihat beasiswa yang dibuka</a>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Beasiswa</th><th scope="col">Diajukan</th><th scope="col">Status pengajuan</th><th scope="col">Pembayaran</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td class="fw-semibold">{{ $application->scholarship->name }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$application->status" /></td>
                            <td>
                                @if ($application->payment)
                                    <x-status-badge :status="$application->payment->status" />
                                @else
                                    {{ $application->status === 'approved' ? 'Belum dikonfirmasi' : '—' }}
                                @endif
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('applicant.applications.show', $application) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Anda belum memiliki pengajuan beasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $applications->links() }}</div>
@endsection
