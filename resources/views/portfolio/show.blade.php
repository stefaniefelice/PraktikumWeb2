@extends('layouts.app')

@section('content')
<h1>{{ $project->title }}</h1>
<p class="text-muted">
    Kategori: {{ $project->category?->name ?? '-' }}
    @if ($project->project_date)
        | Tanggal: {{ $project->project_date->format('d M Y') }}
    @endif
</p>

@if ($project->short_description)
    <p class="lead">{{ $project->short_description }}</p>
@endif
<p>{{ $project->description }}</p>

<p>
    @forelse ($project->technologies as $technology)
        <span class="badge badge-secondary">{{ $technology->name }}</span>
    @empty
        Teknologi: {{ $project->tech_stack }}
    @endforelse
</p>

<p>
    @if ($project->project_url)
        <a href="{{ $project->project_url }}" class="btn btn-primary btn-sm" target="_blank" rel="noopener">Buka Project</a>
    @endif
    @if ($project->repository_url)
        <a href="{{ $project->repository_url }}" class="btn btn-outline-secondary btn-sm" target="_blank" rel="noopener">Repository</a>
    @endif
</p>

@if ($project->thumbnail)
    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="img-fluid mb-4" style="max-width:480px">
@endif

<h2 class="h5">Gallery</h2>
<div class="row">
    @forelse ($project->images as $img)
        <div class="col-6 col-md-3 mb-3">
            <figure class="mb-0">
                <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->title }}" class="img-fluid">
                @if ($img->caption)
                    <figcaption class="small text-muted">{{ $img->caption }}</figcaption>
                @endif
            </figure>
        </div>
    @empty
        <p class="col-12">Belum ada gambar gallery.</p>
    @endforelse
</div>

<p><a href="{{ route('portfolio.index') }}">Kembali ke Portfolio</a></p>
@endsection