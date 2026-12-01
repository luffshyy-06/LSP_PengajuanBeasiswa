@php
    $flashes = [
        'success' => session('success'),
        'error' => session('error') ?? ($errors->any() ? 'Periksa kembali isian yang ditandai.' : null),
    ];
@endphp

@if (array_filter($flashes))
    <div class="flash-stack" aria-label="Notifikasi">
        @foreach (['success' => ['Berhasil', 'check2-circle'], 'error' => ['Terjadi masalah', 'exclamation-circle']] as $type => [$title, $icon])
            @if ($flashes[$type])
                <div class="flash-toast flash-{{ $type }}" data-flash="{{ $type }}"
                     role="{{ $type === 'success' ? 'status' : 'alert' }}">
                    <i class="bi bi-{{ $icon }} flash-icon" aria-hidden="true"></i>
                    <div class="flash-content">
                        <strong>{{ $title }}</strong>
                        <p>{{ $flashes[$type] }}</p>
                    </div>
                    <button type="button" class="btn-close" data-close-flash aria-label="Tutup notifikasi"></button>
                </div>
            @endif
        @endforeach
    </div>
@endif
