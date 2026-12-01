@props(['scholarship', 'detailRoute' => 'scholarships.show', 'headingTag' => 'h2', 'applicationUrl' => null, 'archived' => false])

@php
    $upcoming = ! $archived && $scholarship->isUpcoming();
    $linkCoversCard = ! $applicationUrl && ! $archived;
    $schedule = ($upcoming ? $scholarship->opens_at : $scholarship->closes_at)
        ->timezone(config('app.display_timezone'))
        ->locale('id');
@endphp

<article @class(['cover-card', 'action-card' => $linkCoversCard])>
    <div class="cover-frame">
        <x-cover-image :source="$scholarship->coverUrl()" :fallback="asset('images/cover-beasiswa.jpg')" class="cover-photo" />
    </div>
    <div class="cover-content">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
            <p class="cover-meta mb-0"><i class="bi bi-calendar3" aria-hidden="true"></i> Periode {{ $scholarship->periode }}</p>
            @if ($applicationUrl)
                <a class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis text-decoration-underline px-3 py-2"
                   href="{{ $applicationUrl }}"
                   aria-label="Sudah diajukan, lihat pengajuan {{ $scholarship->name }}">
                    Sudah diajukan
                </a>
            @elseif ($upcoming)
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Segera dibuka</span>
            @endif
        </div>
        <{{ $headingTag }} class="cover-title">
            @if ($linkCoversCard)
                <a class="stretched-link" href="{{ route($detailRoute, $scholarship) }}">{{ $scholarship->name }}</a>
            @else
                {{ $scholarship->name }}
            @endif
        </{{ $headingTag }}>
        @if ($scholarship->description)
            <p class="cover-description">{{ str($scholarship->description)->limit(118) }}</p>
        @endif
        <div class="cover-card-bottom">
            <span title="{{ $schedule->format('d/m/Y H:i') }} WIB">
                @if ($upcoming)
                    Buka {{ $schedule->translatedFormat('j M Y, H:i') }} WIB
                @else
                    {{ $archived ? 'Ditutup' : 'Tutup' }} {{ $schedule->translatedFormat('j M Y') }}
                @endif
            </span>
            @if ($archived)
                <a class="btn btn-sm btn-outline-primary flex-shrink-0" href="{{ route($detailRoute, $scholarship) }}"
                   aria-label="Lihat detail {{ $scholarship->name }}">Lihat detail</a>
            @elseif ($linkCoversCard)
                <span class="card-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            @endif
        </div>
    </div>
</article>
