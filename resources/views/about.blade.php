@extends('layouts.app')

@section('title', 'About — Stefanie Felice')

@php
    $profilePhoto = collect(['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp'])
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp

@section('content')
<div class="page-intro">
    <div class="row align-items-center">
        <div class="{{ $profilePhoto ? 'col-md-9' : 'col-12' }}">
            <span class="section-kicker">Profil</span>
            <h1 class="mb-3" style="font-size: 2.35rem;">Tentang Saya</h1>
            <p class="mb-0" style="color: var(--berry-700); max-width: 680px; font-size: 1.05rem;">
                Saya Stefanie Felice, mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi, Universitas Gadjah Mada. Saya memiliki minat pada desain perangkat lunak menggunakan Figma (UI/UX) dan pengembangan aplikasi web.
            </p>
        </div>
        @if ($profilePhoto)
            <div class="col-md-3 mt-4 mt-md-0 d-flex justify-content-md-end">
                <div class="creative-photo-mini">
                    <img src="{{ asset($profilePhoto) }}" alt="Stefanie Felice">
                </div>
            </div>
        @endif
    </div>
</div>

<div class="row pt-2">
    <div class="col-md-6 mb-4">
        <div class="pink-card p-4 p-lg-5 h-100">
            <span class="pink-badge mb-3">Design</span>
            <h2 class="h4 mb-2">UI/UX Design</h2>
            <p class="mb-0" style="color: var(--berry-700);">
                Merancang tata letak, wireframe, dan prototype antarmuka aplikasi menggunakan Figma.
            </p>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="pink-card p-4 p-lg-5 h-100">
            <span class="pink-badge mb-3">Development</span>
            <h2 class="h4 mb-2">Web Development</h2>
            <p class="mb-0" style="color: var(--berry-700);">
                Membangun aplikasi web menggunakan PHP, Laravel, Bootstrap, dan MySQL.
            </p>
        </div>
    </div>
</div>
@endsection
