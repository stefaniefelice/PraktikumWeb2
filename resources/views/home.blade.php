@extends('layouts.app')

@section('title', 'Home — Stefanie Felice')

@section('content')
<section class="creative-hero section-block">
    <div class="row align-items-center">
        <div class="col-lg-7 pr-lg-5">
            <span class="section-kicker">UI/UX Enthusiast &amp; Web Developer</span>
            <h1 class="mb-4" style="font-size: 2.75rem; line-height: 1.18;">
                Selamat Datang di <span class="font-italic" style="color: var(--pink-600);">Portfolio Saya</span>
            </h1>
            <p class="mb-4" style="color: var(--berry-700); font-size: 1.06rem; max-width: 560px;">
                Saya <strong>Stefanie Felice</strong>, mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak,
                Sekolah Vokasi, Universitas Gadjah Mada. Saya senang merancang tampilan antarmuka yang lembut
                dan membangun aplikasi web yang nyaman digunakan.
            </p>
            <div class="d-flex flex-wrap pt-2" style="gap: 0.85rem;">
                <a href="{{ route('beranda') }}" class="btn btn-pink">Lihat Karya Pilihan</a>
                <a href="{{ route('portfolio.index') }}" class="btn btn-pink-outline">Semua Project</a>
            </div>
        </div>

        <div class="col-lg-5 mt-5 mt-lg-0">
            <div class="creative-visual-card">
                <div class="d-flex align-items-center mb-4" style="gap: 1rem;">
                    <div class="creative-avatar">SF</div>
                    <div>
                        <h2 class="h4 mb-1">Stefanie Felice</h2>
                        <div class="small" style="color: var(--berry-500);">Yogyakarta &bull; Sekolah Vokasi UGM</div>
                    </div>
                </div>
                <p class="small mb-4" style="color: var(--berry-700);">
                    Berfokus pada eksplorasi desain antarmuka di Figma serta pengembangan aplikasi berbasis Laravel.
                </p>
                <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                    <span class="pink-badge">UI/UX Design</span>
                    <span class="pink-badge">Figma</span>
                    <span class="pink-badge">Laravel</span>
                    <span class="pink-badge">Web Development</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-4" style="border-top: 1px solid rgba(245, 179, 206, 0.45);">
    <div class="row pt-4">
        <div class="col-md-6 mb-4 mb-md-0 pr-md-4">
            <span class="section-kicker">Tentang Saya</span>
            <h2 class="h3 mb-3">Desain yang rapi bertemu kode yang terstruktur.</h2>
            <p class="mb-3" style="color: var(--berry-700);">
                Ketertarikan saya pada dunia visual membawa saya mendalami UI/UX di Figma sekaligus menerjemahkannya ke dalam aplikasi web nyata.
            </p>
            <a href="{{ route('about') }}" class="font-weight-bold small">Kenali lebih dekat &rarr;</a>
        </div>
        <div class="col-md-6 pl-md-4">
            <span class="section-kicker">Kontak &amp; Kolaborasi</span>
            <h2 class="h3 mb-3">Punya ide menarik untuk dikerjakan bersama?</h2>
            <p class="mb-3" style="color: var(--berry-700);">
                Jangan ragu untuk menyapa, berdiskusi seputar desain web, atau mengajukan pertanyaan lewat halaman kontak.
            </p>
            <a href="{{ route('contact') }}" class="font-weight-bold small">Kirim pesan &rarr;</a>
        </div>
    </div>
</section>
@endsection
