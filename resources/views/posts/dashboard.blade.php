@extends('layouts.app')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Projects" :value="$totalProjects" /></div>
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Categories" :value="$totalCategories" color="text-success" /></div>
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Technologies" :value="$totalTechnologies" color="text-info" /></div>
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Skills" :value="$totalSkills" color="text-warning" /></div>
</div>

<div class="row">
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Published" :value="$publishedProjects" color="text-success" /></div>
    <div class="col-6 col-md-3 mb-3"><x-stat-card label="Draft" :value="$draftProjects" color="text-secondary" /></div>
</div>

<div class="row mb-3">
    <div class="col-6 col-xs-6 col-md-3 mb-3">
        <x-stat-card label="Messages" :value="$totalMessages" color="#17a2b8" />
    </div>
    <div class="col-6 col-xs-6 col-md-3 mb-3">
        <x-stat-card label="Belum Dibaca" :value="$unreadMessages" color="#dc3545" />
    </div>
</div>

{{-- Tugas 2: Status Cache --}}
<div class="row mb-4">
    <div class="col-md-6">
        <h4>Status Cache</h4>
        <table class="table table-sm">
            @foreach ($cacheStatus as $key => $ada)
                <tr>
                    <td><code>{{ $key }}</code></td>
                    <td>
                        @if ($ada)
                            <span style="background:#28a745;color:#fff;padding:2px 8px;border-radius:10px;font-size:.8em;">Tersimpan</span>
                        @else
                            <span style="background:#6c757d;color:#fff;padding:2px 8px;border-radius:10px;font-size:.8em;">Kosong</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        <form method="POST" action="{{ route('dashboard.cache.clear') }}">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm">Bersihkan Cache</button>
        </form>
    </div>
</div>

{{-- Tugas 4: Job Pending dan Gagal --}}
<div class="row mb-3">
    <div class="col-6 col-xs-6 col-md-3 mb-3">
        <x-stat-card label="Job Pending" :value="$pendingJobs" color="#fd7e14" />
    </div>
    <div class="col-6 col-xs-6 col-md-3 mb-3">
        <x-stat-card label="Job Gagal" :value="$failedJobs" color="#dc3545" />
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <h2 class="h5">Skill Teratas</h2>
        <ol>
            @foreach ($topSkills as $skill)
                <li>{{ $skill->name }} ({{ $skill->level }}%)</li>
            @endforeach
        </ol>
        @if (Route::has('skills.index'))
            <a href="{{ route('skills.index') }}">Kelola Skill</a>
        @endif
    </div>
    <div class="col-md-6">
        <h2 class="h5">Project per Kategori</h2>
        <ul>
            @foreach ($categories as $category)
                <li>{{ $category->name }}: {{ $category->projects_count }} project</li>
            @endforeach
        </ul>
    </div>
</div>

<h2 class="h5 mt-4">Project Terbaru</h2>
<table class="table">
    <thead>
        <tr><th>Judul</th><th>Kategori</th><th>Dibuat</th></tr>
    </thead>
    <tbody>
        @forelse ($latestProjects as $project)
            <tr>
                <td>{{ $project->title }}</td>
                <td>{{ $project->category?->name ?? '-' }}</td>
                <td>{{ $project->created_at?->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada project.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection