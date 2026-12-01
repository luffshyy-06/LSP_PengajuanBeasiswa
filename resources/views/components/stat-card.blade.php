@props(['label', 'total', 'icon', 'destination' => null, 'tone' => 'green'])

<article class="stat-card action-card stat-{{ $tone }}">
    <div class="stat-top">
        <span class="stat-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
        @if ($destination)
            <i class="bi bi-arrow-up-right stat-arrow" aria-hidden="true"></i>
        @endif
    </div>
    <p class="stat-number">{{ $total }}</p>
    @if ($destination)
        <a class="stretched-link stat-label" href="{{ route($destination) }}">{{ $label }}</a>
    @else
        <span class="stat-label">{{ $label }}</span>
    @endif
</article>
