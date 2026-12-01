@extends('layouts.applicant')

@section('title', 'Pembayaran')
@section('page-heading', 'Pembayaran')

@section('content')
    @if ($paymentReminders->isNotEmpty())
        <section class="alert alert-warning mb-4" aria-labelledby="payment-reminders-heading">
            <h2 class="h5 mb-3" id="payment-reminders-heading">
                <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>
                Perlu konfirmasi pembayaran
            </h2>
            <ul class="list-unstyled d-grid gap-3 mb-0">
                @foreach ($paymentReminders as $application)
                    @php
                        $isResubmission = $application->payment?->status === 'rejected';
                        $actionLabel = $isResubmission ? 'Kirim ulang bukti' : 'Konfirmasi pembayaran';
                    @endphp
                    <li class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                        <div>
                            <p class="fw-semibold text-break mb-0">{{ $application->scholarship->name }}</p>
                            <p class="small mb-0">
                                @if ($isResubmission)
                                    Bukti pembayaran ditolak.
                                @else
                                    Biaya pendaftaran Rp {{ number_format($application->scholarship->fee_amount, 2, ',', '.') }}
                                @endif
                            </p>
                        </div>
                        <a class="btn btn-sm btn-primary flex-shrink-0"
                           href="{{ route('applicant.payments.create', $application) }}"
                           aria-label="{{ $actionLabel }} untuk {{ $application->scholarship->name }}">{{ $actionLabel }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.applications.index') }}">Lihat pengajuan saya</a>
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
