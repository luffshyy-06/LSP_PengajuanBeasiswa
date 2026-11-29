@props(['status'])

@php
    [$label, $color] = match ($status) {
        'approved' => ['Disetujui', 'success'],
        'rejected' => ['Ditolak', 'danger'],
        default => ['Menunggu verifikasi', 'warning'],
    };
@endphp

<span class="badge text-bg-{{ $color }}">{{ $label }}</span>
