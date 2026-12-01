<x-cover-image :source="$announcement->coverUrl()" :fallback="asset('images/cover-pengumuman.jpg')" class="detail-cover" />
<h1 class="detail-title text-break">{{ $announcement->title }}</h1>
<p class="small text-muted mb-3">
    {{ $announcement->scholarship?->name ?? 'Umum' }} · {{ $announcement->created_at->timezone(config('app.display_timezone'))->format('d/m/Y') }}
</p>
<div class="text-break" style="white-space: pre-wrap">{{ $announcement->body }}</div>
