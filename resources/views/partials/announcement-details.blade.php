<h1 class="h4 mb-2 text-break">{{ $announcement->title }}</h1>
<p class="small text-muted mb-3">
    {{ $announcement->scholarship?->name ?? 'Umum' }} · {{ $announcement->created_at->format('d/m/Y') }}
</p>
<div class="text-break" style="white-space: pre-wrap">{{ $announcement->body }}</div>
