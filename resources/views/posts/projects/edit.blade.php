@extends('layouts.app')

@section('content')
<h1>Edit Project</h1>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="title">Judul</label>
        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $project->title) }}">
    </div>

    <div class="form-group">
        <label for="short_description">Deskripsi Singkat</label>
        <input type="text" id="short_description" name="short_description" class="form-control" value="{{ old('short_description', $project->short_description) }}">
    </div>

    <div class="form-group">
        <label for="description">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $project->description) }}</textarea>
    </div>

    <div class="form-group">
        <label for="tech_stack">Teknologi (teks)</label>
        <input type="text" id="tech_stack" name="tech_stack" class="form-control" value="{{ old('tech_stack', $project->tech_stack) }}">
    </div>

    <div class="form-group">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" class="form-control">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Technologies</label><br>
        @foreach ($technologies as $technology)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="technologies[]" id="tech{{ $technology->id }}" value="{{ $technology->id }}" @checked(in_array($technology->id, old('technologies', $project->technologies->pluck('id')->all())))>
                <label class="form-check-label" for="tech{{ $technology->id }}">{{ $technology->name }}</label>
            </div>
        @endforeach
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="form-control">
            <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
            <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
        </select>
    </div>

    <div class="form-group">
        <label for="project_date">Tanggal Project</label>
        <input type="date" id="project_date" name="project_date" class="form-control" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}">
    </div>

    <div class="form-group form-check">
        <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
        <label class="form-check-label" for="is_featured">Project unggulan</label>
    </div>

    <div class="form-group">
        <label for="project_url">URL Project</label>
        <input type="text" id="project_url" name="project_url" class="form-control" value="{{ old('project_url', $project->project_url) }}">
    </div>

    <div class="form-group">
        <label for="repository_url">URL Repository</label>
        <input type="text" id="repository_url" name="repository_url" class="form-control" value="{{ old('repository_url', $project->repository_url) }}">
    </div>

    <div class="form-group">
        <label for="thumbnail">Thumbnail</label><br>
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" width="150" class="mb-2"><br>
        @endif
        <input type="file" id="thumbnail" name="thumbnail" class="form-control-file" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

<hr>
<h2 class="h5">Gallery ({{ $project->images->count() }}/10)</h2>

<form action="{{ route('projects.images.store', $project) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <input type="file" name="images[]" class="form-control-file" accept="image/*" multiple>
    </div>
    <button type="submit" class="btn btn-secondary">Upload</button>
</form>

<div class="row mt-3">
    @foreach ($project->images as $image)
        <div class="col-6 col-md-3 mb-4">
            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?: $project->title }}" class="img-fluid mb-2">

            <form method="POST" action="{{ route('projects.images.update', [$project, $image]) }}" class="mb-1">
                @csrf
                @method('PUT')
                <input type="text" name="caption" class="form-control form-control-sm mb-1" value="{{ $image->caption }}" placeholder="Caption">
                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan Caption</button>
            </form>

            <form method="POST" action="{{ route('projects.images.destroy', [$project, $image]) }}" onsubmit="return confirm('Hapus gambar ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </div>
    @endforeach
</div>
@endsection