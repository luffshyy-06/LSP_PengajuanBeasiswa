<h1 class="h4 mb-3">{{ $application->scholarship->name }}</h1>
<dl class="row">
    <dt class="col-sm-4">Periode</dt><dd class="col-sm-8">{{ $application->scholarship->periode }}</dd>
    <dt class="col-sm-4">Tanggal pengajuan</dt><dd class="col-sm-8">{{ $application->created_at->format('d/m/Y H:i') }}</dd>
    <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><x-status-badge :status="$application->status" /></dd>
    <dt class="col-sm-4">Diverifikasi oleh</dt><dd class="col-sm-8">{{ $application->reviewer?->username ?? '—' }}</dd>
    <dt class="col-sm-4">Tanggal verifikasi</dt><dd class="col-sm-8">{{ $application->reviewed_at?->format('d/m/Y H:i') ?? '—' }}</dd>
</dl>
<h2 class="h6">Motivasi</h2>
<p class="text-break" style="white-space: pre-wrap">{{ $application->motivation }}</p>
<a href="{{ $documentUrl }}" class="btn btn-outline-primary">Unduh dokumen PDF</a>
