@extends('layouts.app')

@section('title', 'Portfolio — Stefanie Felice')

@section('content')
<div class="page-intro">
    <span class="section-kicker">Arsip Karya</span>
    <h1 class="mb-2" style="font-size: 2.35rem;">Portfolio</h1>
    <p class="mb-0" style="color: var(--berry-700); max-width: 600px;">
        Jelajahi berbagai project yang pernah saya kerjakan berdasarkan kategori maupun teknologi.
    </p>
</div>

<div class="pink-card p-4 mb-5">
    <form method="GET" action="{{ route('portfolio.index') }}">
        <div class="form-row align-items-end">
            <div class="col-md-3 mb-3 mb-md-0">
                <label for="search" class="small">Kata Kunci</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Cari project..." value="{{ request('search') }}">
            </div>

            <div class="col-md-2 mb-3 mb-md-0">
                <label for="category" class="small">Kategori</label>
                <select id="category" name="category" class="form-control">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-3 mb-md-0">
                <label for="technology" class="small">Technology</label>
                <select id="technology" name="technology" class="form-control">
                    <option value="">Semua technology</option>
                    @foreach ($technologies as $t)
                        <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-3 mb-md-0">
                <label for="sort" class="small">Urutkan</label>
                <select id="sort" name="sort" class="form-control">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                    <option value="az" @selected(request('sort') === 'az')>Judul A-Z</option>
                    <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal Project</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-center" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-pink flex-grow-1">Cari</button>
                @if (request()->anyFilled(['search', 'category', 'technology', 'sort']))
                    <a href="{{ route('portfolio.index') }}" class="btn btn-pink-outline">Reset</a>
                @endif
            </div>
        </div>
    </form>
</div>

<div class="d-flex align-items-center justify-content-between mb-4">
    <p class="mb-0 small font-weight-semibold" style="color: var(--berry-500);">
        {{ $projects->total() }} project ditemukan
    </p>
</div>

<div class="row">
    @forelse ($projects as $project)
        <div class="col-md-4 mb-4">
            <article class="pink-card pink-card-hover h-100 d-flex flex-column overflow-hidden">
                <div class="pink-thumb-frame">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}">
                    @else
                        <div class="pink-thumb-placeholder">{{ $project->category?->name ?? 'Portfolio' }}</div>
                    @endif
                </div>
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 0.4rem;">
                        <span class="pink-badge">{{ $project->category?->name ?? '-' }}</span>
                        @if ($project->project_date)
                            <span class="small" style="color: var(--berry-500);">{{ $project->project_date->format('d M Y') }}</span>
                        @endif
                    </div>

                    <h2 class="h5 mb-2">
                        <a href="{{ route('portfolio.show', $project) }}" style="color: var(--berry-900);">{{ $project->title }}</a>
                    </h2>

                    @if ($project->short_description)
                        <p class="small mb-4" style="color: var(--berry-700);">{{ $project->short_description }}</p>
                    @endif

                    <div class="mt-auto">
                        <div class="d-flex flex-wrap mb-3" style="gap: 0.35rem;">
                            @foreach ($project->technologies as $technology)
                                <span class="pink-badge pink-badge-soft">{{ $technology->name }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('portfolio.show', $project) }}" class="small font-weight-bold">Lihat detail &rarr;</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="pink-soft-panel p-5 text-center">
                <p class="h5 mb-2">Tidak ada project yang cocok.</p>
                <p class="small mb-4" style="color: var(--berry-500);">Coba ubah kata kunci atau reset filter pencarian.</p>
                <a href="{{ route('portfolio.index') }}" class="btn btn-sm btn-pink-outline">Tampilkan Semua</a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-3">
    {{ $projects->links() }}
</div>
@endsection
