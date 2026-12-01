<footer class="site-footer @if ($compact ?? false) site-footer-compact @endif">
    <div class="portal-container">
        <div class="footer-main">
            <div>
                @include('partials.brand')
                <p class="footer-description">Portal informasi dan pengajuan beasiswa.</p>
            </div>
            <nav class="footer-links" aria-label="Navigasi footer">
                <a href="{{ route('scholarships.index') }}">Daftar Beasiswa</a>
                <a href="{{ route('announcements.index') }}">Pengumuman</a>
                <a href="{{ route('home') }}#cara-mendaftar">Cara Mendaftar</a>
            </nav>
        </div>
        <div class="footer-bottom">© {{ now()->year }} Beasiswa LSP</div>
    </div>
</footer>
