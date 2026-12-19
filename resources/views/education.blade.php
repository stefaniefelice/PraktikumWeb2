@extends('layouts.app')

@section('title', 'Education — Stefanie Felice')

@php
    $daftarPendidikan = isset($educations) && $educations->isNotEmpty()
        ? $educations
        : collect([
            (object) [
                'institution' => 'Universitas Gadjah Mada',
                'major'       => 'D-IV Teknologi Rekayasa Perangkat Lunak',
                'period'      => '2025 - sekarang',
            ],
            (object) [
                'institution' => 'SMA Negeri 2 Jakarta',
                'major'       => 'Jakarta',
                'period'      => '2022 - 2025',
            ],
        ]);
@endphp

@section('content')
<div class="page-intro">
    <span class="section-kicker">Akademik</span>
    <h1 class="mb-3" style="font-size: 2.35rem;">Riwayat Pendidikan</h1>
    <p class="mb-0" style="color: var(--berry-700); max-width: 640px;">
        Latar belakang pendidikan yang membentuk dasar saya dalam desain dan rekayasa perangkat lunak.
    </p>
</div>

<div class="row">
    <div class="col-lg-8">
        @if ($daftarPendidikan->isNotEmpty())
            <div class="pink-timeline py-2">
                @foreach ($daftarPendidikan as $item)
                    <div class="pink-timeline-item">
                        <span class="pink-badge pink-badge-soft mb-2">{{ $item->period }}</span>
                        <h2 class="h4 mb-1">{{ $item->institution }}</h2>
                        <p class="mb-0" style="color: var(--berry-700);">{{ $item->major }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pink-card p-4">
                <p class="mb-0">Belum ada data riwayat pendidikan.</p>
            </div>
        @endif
    </div>
</div>
@endsection
