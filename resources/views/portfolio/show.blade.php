@extends('layouts.app')

@section('title', $project->title . ' — Stefanie Felice')

@section('content')
<div class="mb-4">
    <a href="{{ route('portfolio.index') }}" class="btn btn-sm btn-pink-outline">&larr; Kembali ke Portfolio</a>
</div>

<div class="pink-card p-4 p-md-5 mb-5">
    <div class="row align-items-start">
        <div class="{{ $project->thumbnail ? 'col-lg-7 pr-lg-4' : 'col-12' }}">
            <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 0.5rem;">
                <span class="pink-badge">{{ $project->category?->name ?? '-' }}</span>
                @if ($project->project_date)
                    <span class="pink-badge pink-badge-soft">{{ $project->project_date->format('d M Y') }}</span>
                @endif
                @if ($project->is_featured)
                    <span class="pink-badge" style="background: #fef3c7; color: #b45309;">Pilihan</span>
                @endif
            </div>

            <h1 class="mb-3" style="font-size: 2.2rem;">{{ $project->title }}</h1>

            @if ($project->short_description)
                <p class="lead mb-4" style="color: var(--berry-700);">{{ $project->short_description }}</p>
            @endif

            <p class="mb-4" style="color: var(--berry-900); line-height: 1.75;">{{ $project->description }}</p>

            <div class="mb-4">
                <div class="small font-weight-bold mb-2" style="color: var(--berry-500);">Teknologi</div>
                <div class="d-flex flex-wrap" style="gap: 0.45rem;">
                    @forelse ($project->technologies as $technology)
                        <span class="pink-badge pink-badge-soft">{{ $technology->name }}</span>
                    @empty
                        <span class="pink-badge pink-badge-soft">{{ $project->tech_stack }}</span>
                    @endforelse
                </div>
            </div>

            <div class="d-flex flex-wrap pt-2" style="gap: 0.7rem;">
                @if ($project->project_url)
                    <a href="{{ $project->project_url }}" class="btn btn-pink" target="_blank" rel="noopener">Buka Project &nearr;</a>
                @endif
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" class="btn btn-pink-outline" target="_blank" rel="noopener">Repository &nearr;</a>
                @endif
            </div>
        </div>

        @if ($project->thumbnail)
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="pink-soft-panel p-2" style="border-radius: 20px;">
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="img-fluid w-100" style="border-radius: 14px;">
                </div>
            </div>
        @endif
    </div>
</div>

<section>
    <div class="d-flex align-items-baseline justify-content-between mb-4">
        <h2 class="h3 mb-0">Gallery</h2>
        <span class="small font-weight-semibold" style="color: var(--berry-500);">{{ $project->images->count() }} gambar</span>
    </div>

    <div class="row">
        @forelse ($project->images as $img)
            <div class="col-6 col-md-3 mb-4">
                <div class="pink-card p-2 h-100" style="border-radius: 18px;">
                    <figure class="mb-0">
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->title }}" class="img-fluid w-100" style="border-radius: 12px; aspect-ratio: 4/3; object-fit: cover;">
                        @if ($img->caption)
                            <figcaption class="small mt-2 px-1" style="color: var(--berry-700);">{{ $img->caption }}</figcaption>
                        @endif
                    </figure>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="pink-soft-panel p-4">
                    <p class="mb-0 small" style="color: var(--berry-500);">Belum ada gambar gallery.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
