@if ($scholarship->isUpcoming())
    <p class="alert alert-info mb-0">
        Pendaftaran dibuka pada {{ $scholarship->opens_at->timezone(config('app.display_timezone'))->locale('id')->translatedFormat('j F Y, H:i') }} WIB.
    </p>
@else
    <p class="alert alert-secondary mb-0">Pendaftaran sudah ditutup.</p>
@endif
