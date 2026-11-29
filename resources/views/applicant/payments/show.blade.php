@extends('layouts.applicant')

@section('title', 'Detail Pembayaran')
@section('page-heading', 'Detail Pembayaran')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.payments.index') }}">Kembali ke pembayaran</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.payment-details', ['proofUrl' => route('applicant.payments.proof', $payment)])

            <hr>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="{{ route('applicant.applications.show', $payment->application) }}">Lihat pengajuan</a>
                @if ($payment->status === 'rejected' && $payment->application->status === 'approved')
                    <a class="btn btn-primary" href="{{ route('applicant.payments.create', $payment->application) }}">Kirim ulang bukti</a>
                @endif
            </div>
        </div>
    </div>
@endsection
