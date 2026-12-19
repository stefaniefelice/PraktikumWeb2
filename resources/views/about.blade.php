@extends('layouts.app')

@section('title', 'About — Stefanie Felice')

@section('content')
<div class="page-intro">
    <span class="section-kicker">Profil</span>
    <h1 class="mb-3" style="font-size: 2.35rem;">Tentang Saya</h1>
    <p class="mb-0" style="color: var(--berry-700); max-width: 680px; font-size: 1.05rem;">
        Saya memiliki minat pada desain perangkat lunak menggunakan Figma, khususnya pada sisi
        <strong>User Interface</strong> dan <strong>User Experience</strong>, serta menuangkannya ke dalam website yang fungsional.
    </p>
</div>

<div class="row pt-2">
    <div class="col-md-6 mb-4">
        <div class="pink-card p-4 p-lg-5 h-100">
            <span class="pink-badge mb-3">Design</span>
            <h2 class="h4 mb-3">UI/UX &amp; Prototyping</h2>
            <p class="mb-0" style="color: var(--berry-700);">
                Merancang tata letak yang bersih, pemilihan warna yang nyaman di mata, serta alur interaksi yang intuitif bagi pengguna.
            </p>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="pink-card p-4 p-lg-5 h-100">
            <span class="pink-badge mb-3">Development</span>
            <h2 class="h4 mb-3">Web Development</h2>
            <p class="mb-0" style="color: var(--berry-700);">
                Mengembangkan aplikasi web menggunakan Laravel dan basis data relasional agar desain visual dapat berjalan dengan lancar.
            </p>
        </div>
    </div>
</div>
@endsection
