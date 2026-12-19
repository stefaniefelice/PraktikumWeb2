@extends('layouts.app')

@section('title', 'Beranda Portofolio — Stefanie Felice')

@php
    $profilePhoto = collect(['images/profile.jpg', 'images/profile.jpeg', 'images/profile.png', 'images/profile.webp'])
        ->first(fn ($path) => file_exists(public_path($path)));
@endphp

@section('content')
<div class="page-intro">
    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 1.5rem;">
        <div class="d-flex align-items-center" style="gap: 1.25rem;">
            <div class="creative-photo-mini d-flex align-items-center justify-content-center">
                @if ($profilePhoto)
                    <img src="{{ asset($profilePhoto) }}" alt="Stefanie Felice">
                @else
                    <span class="font-display font-weight-bold" style="font-size: 1.5rem; color: var(--pink-600);">SF</span>
                @endif
            </div>
            <div>
                <span class="section-kicker">Portfolio</span>
                <h1 class="mb-2" style="font-size: 2.25rem;">Beranda Portofolio</h1>
                <p class="mb-0" style="color: var(--berry-700); max-width: 560px;">
                    Ringkasan project pilihan, keterampilan, pengalaman, dan riwayat pendidikan saya.
                </p>
            </div>
        </div>
        <a href="{{ route('portfolio.index') }}" class="btn btn-pink">Lihat semua project &rarr;</a>
    </div>
</div>

<section class="section-block">
    <div class="d-flex align-items-baseline justify-content-between mb-4">
        <h2 class="h3 mb-0">Project Unggulan</h2>
        <span class="small font-weight-semibold" style="color: var(--berry-500);">{{ $featured->count() }} project</span>
    </div>

    <div class="row">
        @forelse ($featured as $project)
            <div class="col-md-4 mb-4">
                <article class="pink-card pink-card-hover h-100 d-flex flex-column overflow-hidden">
                    <div class="pink-thumb-frame">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}">
                        @else
                            <div class="pink-thumb-placeholder">{{ $project->category?->name ?? 'Project' }}</div>
                        @endif
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="mb-2">
                            <span class="pink-badge">{{ $project->category?->name ?? '-' }}</span>
                        </div>
                        <h3 class="h5 mb-2">{{ $project->title }}</h3>
                        @if ($project->short_description)
                            <p class="small mb-4" style="color: var(--berry-700);">{{ $project->short_description }}</p>
                        @endif
                        <div class="mt-auto pt-2">
                            <a href="{{ route('portfolio.show', $project) }}" class="small font-weight-bold">Lihat detail &rarr;</a>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="pink-soft-panel p-5 text-center">
                    <p class="mb-0" style="color: var(--berry-500);">Belum ada project unggulan.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="section-block">
    <div class="row">
        <div class="col-lg-7 mb-4 mb-lg-0 pr-lg-4">
            <div class="pink-card p-4 p-lg-5 h-100">
                <span class="section-kicker">Kemampuan</span>
                <h2 class="h4 mb-4">Skill</h2>
                @forelse ($skills as $skill)
                    <div class="mb-4 last:mb-0">
                        <div class="d-flex justify-content-between small font-weight-bold mb-2">
                            <span>{{ $skill->name }}</span>
                            <span style="color: var(--pink-600);">{{ $skill->level }}%</span>
                        </div>
                        <div class="pink-progress">
                            <div class="pink-progress-bar" style="width: {{ min(100, max(0, (int) $skill->level)) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="small mb-0" style="color: var(--berry-500);">Belum ada data skill.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="pink-soft-panel p-4 p-lg-5 h-100">
                <span class="section-kicker">Bidang</span>
                <h2 class="h4 mb-4">Kategori</h2>
                <div class="d-flex flex-wrap" style="gap: 0.65rem;">
                    @forelse ($categories as $category)
                        <a href="{{ route('portfolio.index', ['category' => $category->slug]) }}" class="pink-badge" style="font-size: 0.88rem; padding: 0.5rem 1.15rem;">
                            {{ $category->name }}
                        </a>
                    @empty
                        <p class="small mb-0" style="color: var(--berry-500);">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-3">
    <div class="row">
        <div class="col-md-6 mb-5 mb-md-0 pr-md-4">
            <span class="section-kicker">Pengalaman</span>
            <h2 class="h4 mb-4">Pengalaman</h2>
            @if ($experiences->count())
                <div class="pink-timeline">
                    @foreach ($experiences as $item)
                        <div class="pink-timeline-item">
                            <div class="font-weight-bold">{{ $item->position }}</div>
                            <div class="small mt-1" style="color: var(--berry-700);">{{ $item->company }}</div>
                            <span class="pink-badge pink-badge-soft mt-2">{{ $item->period }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small mb-0" style="color: var(--berry-500);">Belum ada data pengalaman.</p>
            @endif
        </div>

        <div class="col-md-6 pl-md-4">
            <span class="section-kicker">Studi</span>
            <h2 class="h4 mb-4">Pendidikan</h2>
            @if ($educations->count())
                <div class="pink-timeline">
                    @foreach ($educations as $item)
                        <div class="pink-timeline-item">
                            <div class="font-weight-bold">{{ $item->institution }}</div>
                            <div class="small mt-1" style="color: var(--berry-700);">{{ $item->major }}</div>
                            <span class="pink-badge pink-badge-soft mt-2">{{ $item->period }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small mb-0" style="color: var(--berry-500);">Belum ada data pendidikan.</p>
            @endif
        </div>
    </div>
</section>
@endsection
