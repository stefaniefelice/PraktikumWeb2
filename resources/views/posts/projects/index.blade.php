@extends('layouts.app')

@section('content')
<h1>Kelola Project</h1>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<p>
    <a href="{{ route('projects.create') }}">+ Tambah Project</a> |
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
</p>

<form method="GET" action="{{ route('projects.index') }}" class="form-inline mb-3">
    <input type="text" name="search" class="form-control mr-2 mb-2" placeholder="Cari judul..." value="{{ request('search') }}">

    <select name="status" class="form-control mr-2 mb-2">
        <option value="">Semua status</option>
        <option value="published" @selected(request('status') === 'published')>Published</option>
        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
    </select>

    <button type="submit" class="btn btn-primary mb-2 mr-2">Cari</button>

    @if (request()->anyFilled(['search', 'status']))
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary mb-2">Reset</a>
    @endif
</form>

<p class="text-muted">{{ $projects->total() }} project ditemukan</p>

<table class="table">
    <thead>
        <tr>
            <th>Thumbnail</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($projects as $project)
            <tr>
                <td>
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" width="80">
                    @endif
                </td>
                <td>{{ $project->title }}</td>
                <td>{{ $project->category?->name ?? '-' }}</td>
                <td>
                    <span class="badge badge-{{ $project->status === 'published' ? 'success' : 'secondary' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('portfolio.show', $project) }}">Lihat</a> |
                    <a href="{{ route('projects.edit', $project) }}">Edit</a> |
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" style="display:inline" onsubmit="return confirm('Hapus project ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link p-0">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada project yang cocok.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $projects->links() }}
@endsection