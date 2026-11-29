<h1 class="h4 mb-3">{{ $payment->application->scholarship->name }}</h1>
<dl class="row">
    <dt class="col-sm-4">Nama pengirim</dt><dd class="col-sm-8">{{ $payment->sender_name }}</dd>
    <dt class="col-sm-4">Tanggal transfer</dt><dd class="col-sm-8">{{ $payment->payment_date->format('d/m/Y') }}</dd>
    <dt class="col-sm-4">Rekening tujuan</dt>
    <dd class="col-sm-8">
        {{ $payment->bankAccount->bank_name }} · {{ $payment->bankAccount->account_number }}
        ({{ $payment->bankAccount->account_holder_name }})
    </dd>
    <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><x-status-badge :status="$payment->status" /></dd>
    <dt class="col-sm-4">Diverifikasi oleh</dt><dd class="col-sm-8">{{ $payment->reviewer?->username ?? '—' }}</dd>
    <dt class="col-sm-4">Tanggal verifikasi</dt><dd class="col-sm-8">{{ $payment->reviewed_at?->format('d/m/Y H:i') ?? '—' }}</dd>
</dl>
<a href="{{ $proofUrl }}" class="btn btn-outline-primary">Unduh bukti transfer</a>
