@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-heading', 'Detail Pembayaran')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.payments.index') }}">Kembali ke pembayaran</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <p class="mb-2">
                Pengajuan oleh <a href="{{ route('admin.applications.show', $payment->application) }}">{{ $payment->application->applicant->full_name }}</a>
            </p>
            @include('partials.payment-details', ['proofUrl' => route('admin.payments.proof', $payment)])

            @if ($payment->status === 'pending' && $payment->application->status === 'approved')
                <hr>
                <x-decision-form :action="route('admin.payments.verify', $payment)" />
            @endif
        </div>
    </div>
@endsection
