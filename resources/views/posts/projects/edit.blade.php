@extends('layouts.app')

@section('title', 'Edit Project — Admin')

@section('content')
<div class="page-intro">
    <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
        <div>
            <span class="section-kicker">Perbarui Project</span>
            <h1 class="mb-0" style="font-size: 2.2rem;">Edit Project</h1>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-pink-outline">&larr; Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="pink-card p-4 p-md-5 mb-5">
    <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $project->title) }}">
        </div>

        <div class="form-group mb-4">
            <label for="short_description">Deskripsi Singkat</label>
            <input type="text" id="short_description" name="short_description" class="form-control" value="{{ old('short_description', $project->short_description) }}">
        </div>

        <div class="form-group mb-4">
            <label for="description">Deskripsi Lengkap</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="tech_stack">Teknologi (teks)</label>
                <input type="text" id="tech_stack" name="tech_stack" class="form-control" value="{{ old('tech_stack', $project->tech_stack) }}">
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group mb-4">
            <label>Technologies</label>
            <div class="p-3" style="background: var(--pink-soft); border-radius: 14px; border: 1px solid var(--pink-200);">
                @foreach ($technologies as $technology)
                    <div class="form-check form-check-inline mr-3">
                        <input class="form-check-input" type="checkbox" name="technologies[]" id="tech{{ $technology->id }}" value="{{ $technology->id }}" @checked(in_array($technology->id, old('technologies', $project->technologies->pluck('id')->all())))>
                        <label class="form-check-label font-weight-normal" for="tech{{ $technology->id }}">{{ $technology->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                    <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                </select>
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="project_date">Tanggal Project</label>
                <input type="date" id="project_date" name="project_date" class="form-control" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="form-group form-check mb-4">
            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
            <label class="form-check-label" for="is_featured">Project unggulan</label>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="project_url">URL Project</label>
                <input type="text" id="project_url" name="project_url" class="form-control" value="{{ old('project_url', $project->project_url) }}">
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="repository_url">URL Repository</label>
                <input type="text" id="repository_url" name="repository_url" class="form-control" value="{{ old('repository_url', $project->repository_url) }}">
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="thumbnail">Thumbnail</label><br>
            @if ($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" width="180" class="mb-3" style="border-radius: 12px; border: 1px solid var(--pink-200);"><br>
            @endif
            <input type="file" id="thumbnail" name="thumbnail" class="form-control-file" accept="image/*">
        </div>

        <button type="submit" class="btn btn-pink">Update</button>
    </form>
</div>

<div class="pink-card p-4 p-md-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 mb-0">Gallery ({{ $project->images->count() }}/10)</h2>
        <span class="small" style="color: var(--berry-500);">Lebar min. 800 px</span>
    </div>

    <form action="{{ route('projects.images.store', $project) }}" method="POST" enctype="multipart/form-data" class="mb-5">
        @csrf
        <div class="form-group mb-3">
            <input type="file" name="images[]" class="form-control-file" accept="image/*" multiple>
        </div>
        <button type="submit" class="btn btn-pink-outline">Upload</button>
    </form>

    <div class="row">
        @foreach ($project->images as $image)
            <div class="col-6 col-md-3 mb-4">
                <div class="pink-soft-panel p-2 h-100 d-flex flex-column" style="border-radius: 16px;">
                    <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?: $project->title }}" class="img-fluid mb-2" style="border-radius: 10px; aspect-ratio: 4/3; object-fit: cover;">

                    <form method="POST" action="{{ route('projects.images.update', [$project, $image]) }}" class="mb-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="caption" class="form-control form-control-sm mb-2" value="{{ $image->caption }}" placeholder="Caption">
                        <button type="submit" class="btn btn-sm btn-pink-outline btn-block">Simpan Caption</button>
                    </form>

                    <form method="POST" action="{{ route('projects.images.destroy', [$project, $image]) }}" class="mt-auto" onsubmit="return confirm('Hapus gambar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-soft-danger btn-block">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
