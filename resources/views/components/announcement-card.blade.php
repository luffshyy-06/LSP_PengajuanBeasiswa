@props(['announcement', 'detailRoute' => 'announcements.show', 'headingTag' => 'h2'])

<article class="cover-card action-card">
    <div class="cover-frame">
        <x-cover-image :source="$announcement->coverUrl()" :fallback="asset('images/cover-pengumuman.jpg')" class="cover-photo" />
    </div>
    <div class="cover-content">
        <p class="cover-meta"><i class="bi bi-megaphone" aria-hidden="true"></i> {{ $announcement->scholarship?->name ?? 'Umum' }}</p>
        <{{ $headingTag }} class="cover-title">
            <a class="stretched-link" href="{{ route($detailRoute, $announcement) }}">{{ $announcement->title }}</a>
        </{{ $headingTag }}>
        <p class="cover-description">{{ str($announcement->body)->limit(118) }}</p>
        <div class="cover-card-bottom">
            <span>{{ $announcement->created_at->timezone(config('app.display_timezone'))->locale('id')->translatedFormat('j M Y') }}</span>
            <span class="card-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </div>
    </div>
</article>
