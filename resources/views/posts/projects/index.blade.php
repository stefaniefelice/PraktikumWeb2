@extends('layouts.app')

@section('title', 'Kelola Project — Admin')

@section('content')
<div class="page-intro">
    <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
        <div>
            <span class="section-kicker">Admin</span>
            <h1 class="mb-0" style="font-size: 2.2rem;">Kelola Project</h1>
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.6rem;">
            <a href="{{ route('projects.create') }}" class="btn btn-pink">+ Tambah Project</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-pink-outline">Dashboard</a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="pink-card p-4 mb-5">
    <form method="GET" action="{{ route('projects.index') }}">
        <div class="form-row align-items-end">
            <div class="col-md-5 mb-3 mb-md-0">
                <label for="search" class="small">Cari Judul</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Cari judul..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <label for="status" class="small">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua status</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-center" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-pink flex-grow-1">Cari</button>
                @if (request()->anyFilled(['search', 'status']))
                    <a href="{{ route('projects.index') }}" class="btn btn-pink-outline">Reset</a>
                @endif
            </div>
        </div>
    </form>
</div>

<p class="small font-weight-semibold mb-3" style="color: var(--berry-500);">{{ $projects->total() }} project ditemukan</p>

<div class="pink-table-wrap table-responsive">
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
                    <td style="width: 108px;">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" width="86" style="border-radius: 10px; aspect-ratio: 16/10; object-fit: cover;">
                        @else
                            <span class="small" style="color: var(--berry-500);">-</span>
                        @endif
                    </td>
                    <td class="font-weight-semibold">{{ $project->title }}</td>
                    <td><span class="pink-badge">{{ $project->category?->name ?? '-' }}</span></td>
                    <td>
                        <span class="status-pill {{ $project->status === 'published' ? 'status-pill-success' : 'status-pill-muted' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
                            <a href="{{ route('portfolio.show', $project) }}" class="btn btn-sm btn-pink-outline">Lihat</a>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-pink">Edit</a>
                            <form method="POST" action="{{ route('projects.destroy', $project) }}" class="m-0" onsubmit="return confirm('Hapus project ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">Tidak ada project yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $projects->links() }}
</div>
@endsection
