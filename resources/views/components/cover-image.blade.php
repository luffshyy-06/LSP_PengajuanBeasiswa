@props(['source', 'fallback', 'alt' => ''])

<img src="{{ $source }}" data-image-fallback="{{ $fallback }}" alt="{{ $alt }}"
     loading="lazy" decoding="async" {{ $attributes }}>
