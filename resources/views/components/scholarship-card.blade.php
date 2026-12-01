@props(['scholarship', 'detailRoute' => 'scholarships.show', 'headingTag' => 'h2'])

@php
    $upcoming = $scholarship->isUpcoming();
    $schedule = ($upcoming ? $scholarship->opens_at : $scholarship->closes_at)
        ->timezone(config('app.display_timezone'))
        ->locale('id');
@endphp

<article class="cover-card action-card">
    <div class="cover-frame">
        <x-cover-image :source="$scholarship->coverUrl()" :fallback="asset('images/cover-beasiswa.jpg')" class="cover-photo" />
    </div>
    <div class="cover-content">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
            <p class="cover-meta mb-0"><i class="bi bi-calendar3" aria-hidden="true"></i> Periode {{ $scholarship->periode }}</p>
            @if ($upcoming)
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Segera dibuka</span>
            @endif
        </div>
        <{{ $headingTag }} class="cover-title">
            <a class="stretched-link" href="{{ route($detailRoute, $scholarship) }}">{{ $scholarship->name }}</a>
        </{{ $headingTag }}>
        @if ($scholarship->description)
            <p class="cover-description">{{ str($scholarship->description)->limit(118) }}</p>
        @endif
        <div class="cover-card-bottom">
            <span title="{{ $schedule->format('d/m/Y H:i') }} WIB">
                @if ($upcoming)
                    Buka {{ $schedule->translatedFormat('j M Y, H:i') }} WIB
                @else
                    Tutup {{ $schedule->translatedFormat('j M Y') }}
                @endif
            </span>
            <span class="card-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
        </div>
    </div>
</article>
