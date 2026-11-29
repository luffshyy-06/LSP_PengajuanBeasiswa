@extends('layouts.applicant')

@section('title', 'Detail Pengajuan')
@section('page-heading', 'Detail Pengajuan')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.applications.index') }}">Kembali ke pengajuan</a>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.application-details', ['documentUrl' => route('applicant.applications.document', $application)])

            @if ($application->status === 'approved')
                <hr>
                <div class="d-flex gap-2 flex-wrap">
                    @if (!$application->payment)
                        <a class="btn btn-primary" href="{{ route('applicant.payments.create', $application) }}">Konfirmasi pembayaran</a>
                    @else
                        <a class="btn btn-outline-primary" href="{{ route('applicant.payments.show', $application->payment) }}">Lihat pembayaran</a>
                        @if ($application->payment->status === 'rejected')
                            <a class="btn btn-primary" href="{{ route('applicant.payments.create', $application) }}">Kirim ulang bukti</a>
                        @endif
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
