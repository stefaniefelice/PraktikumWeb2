@extends('layouts.app')

@section('title', 'Tambah Project — Admin')

@section('content')
<div class="page-intro">
    <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
        <div>
            <span class="section-kicker">Project Baru</span>
            <h1 class="mb-0" style="font-size: 2.2rem;">Tambah Project</h1>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-pink-outline">&larr; Kembali</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="pink-card p-4 p-md-5">
    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-4">
            <label for="title">Judul</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
        </div>

        <div class="form-group mb-4">
            <label for="short_description">Deskripsi Singkat</label>
            <input type="text" id="short_description" name="short_description" class="form-control" value="{{ old('short_description') }}">
        </div>

        <div class="form-group mb-4">
            <label for="description">Deskripsi Lengkap</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="tech_stack">Teknologi (teks)</label>
                <input type="text" id="tech_stack" name="tech_stack" class="form-control" placeholder="Laravel, MySQL, Bootstrap" value="{{ old('tech_stack') }}">
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group mb-4">
            <label>Technologies</label>
            <div class="p-3" style="background: var(--pink-soft); border-radius: 14px; border: 1px solid var(--pink-200);">
                @foreach ($technologies as $technology)
                    <div class="form-check form-check-inline mr-3">
                        <input class="form-check-input" type="checkbox" name="technologies[]" id="tech{{ $technology->id }}" value="{{ $technology->id }}" @checked(in_array($technology->id, old('technologies', [])))>
                        <label class="form-check-label font-weight-normal" for="tech{{ $technology->id }}">{{ $technology->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                    <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                </select>
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="project_date">Tanggal Project</label>
                <input type="date" id="project_date" name="project_date" class="form-control" value="{{ old('project_date') }}">
            </div>
        </div>

        <div class="form-group form-check mb-4">
            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" @checked(old('is_featured'))>
            <label class="form-check-label" for="is_featured">Project unggulan</label>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-4">
                <label for="project_url">URL Project</label>
                <input type="text" id="project_url" name="project_url" class="form-control" placeholder="https://..." value="{{ old('project_url') }}">
            </div>

            <div class="form-group col-md-6 mb-4">
                <label for="repository_url">URL Repository</label>
                <input type="text" id="repository_url" name="repository_url" class="form-control" placeholder="https://github.com/..." value="{{ old('repository_url') }}">
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="thumbnail">Thumbnail</label>
            <input type="file" id="thumbnail" name="thumbnail" class="form-control-file" accept="image/*">
        </div>

        <button type="submit" class="btn btn-pink">Simpan</button>
    </form>
</div>
@endsection
