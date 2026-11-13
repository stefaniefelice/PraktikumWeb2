@extends('layouts.app')

@section('content')
<h1 class="mb-4">Portfolio</h1>

<form method="GET" action="{{ route('portfolio.index') }}" class="form-inline mb-3">
    <input type="text" name="search" class="form-control mr-2 mb-2" placeholder="Cari project..." value="{{ request('search') }}">

    <select name="category" class="form-control mr-2 mb-2">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
        @endforeach
    </select>

    <select name="technology" class="form-control mr-2 mb-2">
        <option value="">Semua technology</option>
        @foreach ($technologies as $t)
            <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>{{ $t->name }}</option>
        @endforeach
    </select>

    <select name="sort" class="form-control mr-2 mb-2">
        <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
        <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
        <option value="az" @selected(request('sort') === 'az')>Judul A-Z</option>
        <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal Project</option>
    </select>

    <button type="submit" class="btn btn-primary mb-2 mr-2">Cari</button>

    @if (request()->anyFilled(['search', 'category', 'technology', 'sort']))
        <a href="{{ route('portfolio.index') }}" class="btn btn-outline-secondary mb-2">Reset</a>
    @endif
</form>

<p class="text-muted">{{ $projects->total() }} project ditemukan</p>

<div class="row">
    @forelse ($projects as $project)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="card-img-top">
                @endif
                <div class="card-body">
                    <h2 class="h5"><a href="{{ route('portfolio.show', $project) }}">{{ $project->title }}</a></h2>
                    <p class="small text-muted mb-1">
                        {{ $project->category?->name ?? '-' }}
                        @if ($project->project_date)
                            | {{ $project->project_date->format('d M Y') }}
                        @endif
                    </p>
                    <p class="small">{{ $project->short_description }}</p>
                    @foreach ($project->technologies as $technology)
                        <span class="badge badge-secondary">{{ $technology->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <p class="col-12">Tidak ada project yang cocok.</p>
    @endforelse
</div>

{{ $projects->links() }}
@endsection