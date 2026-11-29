<h1 class="h4 mb-3">{{ $scholarship->name }}</h1>
<dl class="row">
    <dt class="col-sm-4">Periode</dt><dd class="col-sm-8">{{ $scholarship->periode }}</dd>
    <dt class="col-sm-4">Pendaftaran dibuka</dt><dd class="col-sm-8">{{ $scholarship->opens_at->format('d/m/Y H:i T') }}</dd>
    <dt class="col-sm-4">Pendaftaran ditutup</dt><dd class="col-sm-8">{{ $scholarship->closes_at->format('d/m/Y H:i T') }}</dd>
    <dt class="col-sm-4">Biaya</dt>
    <dd class="col-sm-8">Rp {{ number_format($scholarship->fee_amount, 2, ',', '.') }}</dd>
</dl>
<h2 class="h6">Deskripsi</h2>
<p class="text-break mb-0" style="white-space: pre-wrap">{{ $scholarship->description ?: 'Belum ada deskripsi.' }}</p>
