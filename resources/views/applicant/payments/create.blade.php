@extends('layouts.applicant')

@section('title', 'Konfirmasi Pembayaran')
@section('page-heading', 'Konfirmasi Pembayaran')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.applications.show', $application) }}">Kembali ke pengajuan</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4">{{ $application->scholarship->name }}</h1>
            <p class="fw-semibold mb-4">Biaya Rp {{ number_format($application->scholarship->fee_amount, 2, ',', '.') }}</p>

            @if ($existingPayment)
                <p class="alert alert-warning">Bukti sebelumnya ditolak. Periksa data transfer dan unggah bukti baru.</p>
            @endif

            @if ($bankAccounts->isEmpty())
                <p class="alert alert-warning mb-0">Belum ada rekening tujuan aktif. Hubungi pengelola beasiswa untuk informasi pembayaran.</p>
            @else
                <form action="{{ route('applicant.payments.store', $application) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="bank_account_id">Rekening tujuan transfer</label>
                        <select class="form-select" id="bank_account_id" name="bank_account_id" required>
                            <option value="">Pilih rekening tujuan</option>
                            @foreach ($bankAccounts as $bankAccount)
                                <option value="{{ $bankAccount->id }}" @selected(old('bank_account_id', $existingPayment?->bank_account_id) == $bankAccount->id)>
                                    {{ $bankAccount->bank_name }} · {{ $bankAccount->account_number }} ({{ $bankAccount->account_holder_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="sender_name">Nama pengirim transfer</label>
                            <input class="form-control" id="sender_name" name="sender_name" maxlength="255"
                                   value="{{ old('sender_name', $existingPayment?->sender_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="payment_date">Tanggal transfer</label>
                            <input class="form-control" id="payment_date" name="payment_date" type="date" max="{{ today()->toDateString() }}"
                                   value="{{ old('payment_date', $existingPayment?->payment_date->toDateString()) }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="proof_image">Bukti transfer</label>
                        <input class="form-control" id="proof_image" name="proof_image" type="file" accept="image/jpeg,image/png"
                               aria-describedby="proof-help" required>
                        <div class="form-text" id="proof-help">JPG atau PNG, maksimum 2 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim bukti pembayaran</button>
                </form>
            @endif
        </div>
    </div>
@endsection
