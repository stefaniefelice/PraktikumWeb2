@extends('layouts.app')

@section('title', 'Home — Stefanie Felice')

@php
    $profilePhoto = collect(['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp'])
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp

@section('content')
<section class="creative-hero section-block">
    <div class="row align-items-center">
        <div class="col-lg-7 pr-lg-5">
            <span class="section-kicker">Software Engineering Student</span>
            <h1 class="mb-3" style="font-size: 2.85rem; line-height: 1.15;">
                Stefanie Felice
            </h1>
            <p class="mb-4" style="color: var(--berry-700); font-size: 1.05rem; max-width: 540px;">
                Mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi UGM. Website ini berisi kumpulan project, keterampilan, dan pengalaman saya dalam pengembangan aplikasi web.
            </p>
            <div class="d-flex flex-wrap pt-2" style="gap: 0.85rem;">
                <a href="{{ route('portfolio.index') }}" class="btn btn-pink">Lihat project</a>
                <a href="{{ route('beranda') }}" class="btn btn-pink-outline">Beranda ringkas</a>
            </div>
        </div>

        <div class="col-lg-5 mt-5 mt-lg-0">
            <div class="creative-photo-frame d-flex align-items-center justify-content-center">
                @if ($profilePhoto)
                    <img src="{{ asset($profilePhoto) }}" alt="Stefanie Felice">
                @else
                    <div class="text-center p-4">
                        <div class="creative-avatar mb-3">SF</div>
                        <div class="font-weight-bold" style="color: var(--berry-900);">Stefanie Felice</div>
                        <div class="small mt-1" style="color: var(--berry-500);">TRPL &bull; Sekolah Vokasi UGM</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="pt-4" style="border-top: 1px solid rgba(245, 179, 206, 0.45);">
    <div class="row pt-4">
        <div class="col-md-6 mb-4 mb-md-0 pr-md-4">
            <span class="section-kicker">Tentang Saya</span>
            <h2 class="h4 mb-2">UI/UX &amp; Web Development</h2>
            <p class="mb-3" style="color: var(--berry-700);">
                Saya memiliki minat pada desain antarmuka menggunakan Figma serta pengembangan aplikasi berbasis web dengan Laravel.
            </p>
            <a href="{{ route('about') }}" class="font-weight-bold small">Selengkapnya &rarr;</a>
        </div>
        <div class="col-md-6 pl-md-4">
            <span class="section-kicker">Kontak</span>
            <h2 class="h4 mb-2">Hubungi Saya</h2>
            <p class="mb-3" style="color: var(--berry-700);">
                Jika ingin bertanya atau berdiskusi mengenai project, silakan kirim pesan melalui halaman kontak.
            </p>
            <a href="{{ route('contact') }}" class="font-weight-bold small">Kirim pesan &rarr;</a>
        </div>
    </div>
</section>
@endsection
