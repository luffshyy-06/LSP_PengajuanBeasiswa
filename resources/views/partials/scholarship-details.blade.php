<x-cover-image :source="$scholarship->coverUrl()" :fallback="asset('images/cover-beasiswa.jpg')" class="detail-cover" />
<h1 class="detail-title">{{ $scholarship->name }}</h1>
@php($scheduleTimezone = request()->routeIs('admin.*') ? config('app.timezone') : 'Asia/Jakarta')
<dl class="row">
    <dt class="col-sm-4">Periode</dt><dd class="col-sm-8">{{ $scholarship->periode }}</dd>
    <dt class="col-sm-4">Pendaftaran dibuka</dt><dd class="col-sm-8">{{ $scholarship->opens_at->timezone($scheduleTimezone)->format('d/m/Y H:i T') }}</dd>
    <dt class="col-sm-4">Pendaftaran ditutup</dt><dd class="col-sm-8">{{ $scholarship->closes_at->timezone($scheduleTimezone)->format('d/m/Y H:i T') }}</dd>
    <dt class="col-sm-4">Biaya</dt>
    <dd class="col-sm-8">Rp {{ number_format($scholarship->fee_amount, 2, ',', '.') }}</dd>
</dl>
<h2 class="h6">Deskripsi</h2>
<p class="text-break mb-0" style="white-space: pre-wrap">{{ $scholarship->description ?: 'Belum ada deskripsi.' }}</p>
