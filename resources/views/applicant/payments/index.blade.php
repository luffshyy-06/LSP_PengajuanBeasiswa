@extends('layouts.applicant')

@section('title', 'Pembayaran')
@section('page-heading', 'Pembayaran')

@section('content')
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <a class="btn btn-primary" href="{{ route('applicant.applications.index') }}">Lihat pengajuan saya</a>
        <span class="text-muted">Mulai konfirmasi pembayaran dari detail pengajuan yang disetujui.</span>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Beasiswa</th><th scope="col">Bank</th><th scope="col">Tanggal transfer</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->application->scholarship->name }}</td>
                            <td>{{ $payment->bankAccount->bank_name }}</td>
                            <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$payment->status" /></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('applicant.payments.show', $payment) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Anda belum mengirim konfirmasi pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
@endsection
