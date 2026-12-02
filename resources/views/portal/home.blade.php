@extends('layouts.site')

@section('title', 'Beranda')

@section('page-content')
    <section class="portal-hero">
        <div class="portal-container hero-grid">
            <div class="hero-copy">
                <p class="section-kicker"><span></span> Portal pengajuan beasiswa</p>
                <h1>Buka jalan untuk <em>masa depan.</em></h1>
                <p class="hero-intro">Temukan program beasiswa, kirim dokumen, dan pantau status pengajuan Anda dalam satu tempat.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('scholarships.index') }}">
                        Jelajahi Beasiswa <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-outline-secondary btn-lg" href="#cara-mendaftar">Cara Mendaftar</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="{{ asset('images/beasiswa-hero.jpg') }}" width="960" height="1200" fetchpriority="high"
                     alt="Dua mahasiswa berdiskusi dan belajar bersama di kampus">
            </div>
        </div>
    </section>

    @if ($promotion->video_path)
        <section class="portal-section" aria-labelledby="promotion-title">
            <div class="portal-container">
                <div class="section-heading">
                    <h2 id="promotion-title">{{ $promotion->title }}</h2>
                </div>
                <video class="portal-promotion-video" aria-labelledby="promotion-title" controls playsinline preload="metadata"
                       src="{{ route('media.promotion', ['filename' => basename($promotion->video_path)]) }}">
                    Peramban Anda tidak dapat memutar video ini.
                </video>
            </div>
        </section>
    @endif

    <section class="portal-section" aria-labelledby="available-programs">
        <div class="portal-container">
            <div class="section-heading">
                <div>
                    <p class="section-kicker"><span></span> Pendaftaran dibuka</p>
                    <h2 id="available-programs">Program beasiswa</h2>
                </div>
                <a class="section-link" href="{{ route('scholarships.index') }}">Lihat semua beasiswa <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="cover-grid">
                @forelse ($scholarships as $scholarship)
                    <x-scholarship-card :scholarship="$scholarship" heading-tag="h3" />
                @empty
                    <p class="catalog-empty">Belum ada beasiswa yang sedang dibuka.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="cara-mendaftar" class="portal-section guide-section" aria-labelledby="guide-title">
        <div class="portal-container">
            <div class="section-heading">
                <h2 id="guide-title">Cara mendaftar</h2>
                @guest
                    <a class="section-link" href="{{ route('register') }}">Daftar akun <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @endguest
            </div>
            <ol class="guide-grid">
                <li><i class="bi bi-person-plus" aria-hidden="true"></i><h3>Buat akun</h3><p>Daftar sebagai pendaftar dan tunggu verifikasi akun oleh admin.</p></li>
                <li><i class="bi bi-file-earmark-arrow-up" aria-hidden="true"></i><h3>Kirim pengajuan</h3><p>Pilih program yang sedang dibuka, isi motivasi, dan unggah dokumen PDF.</p></li>
                <li><i class="bi bi-check2-square" aria-hidden="true"></i><h3>Pantau status</h3><p>Cek hasil verifikasi pengajuan dan ikuti langkah pembayaran untuk pengajuan yang disetujui.</p></li>
            </ol>
        </div>
    </section>

    <section class="portal-section" aria-labelledby="recent-announcements">
        <div class="portal-container">
            <div class="section-heading">
                <h2 id="recent-announcements">Pengumuman terbaru</h2>
                <a class="section-link" href="{{ route('announcements.index') }}">Lihat semua pengumuman <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="cover-grid">
                @forelse ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" heading-tag="h3" />
                @empty
                    <p class="catalog-empty">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
