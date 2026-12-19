@extends('layouts.app')

@section('title', 'Dashboard Admin — Stefanie Felice')

@section('content')
@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="page-intro">
    <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
        <div>
            <span class="section-kicker">Panel Admin</span>
            <h1 class="mb-2" style="font-size: 2.2rem;">Dashboard</h1>
            <p class="mb-0" style="color: var(--berry-700);">Ringkasan konten portofolio, status cache, dan antrean pekerjaan.</p>
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.6rem;">
            <a href="{{ route('projects.create') }}" class="btn btn-sm btn-pink">+ Tambah Project</a>
            <a href="{{ route('projects.index') }}" class="btn btn-sm btn-pink-outline">Kelola Project</a>
        </div>
    </div>
</div>

<section class="section-block">
    <div class="row">
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Projects" :value="$totalProjects" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Categories" :value="$totalCategories" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Technologies" :value="$totalTechnologies" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Skills" :value="$totalSkills" /></div>
    </div>

    <div class="row">
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Published" :value="$publishedProjects" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Draft" :value="$draftProjects" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Messages" :value="$totalMessages" /></div>
        <div class="col-6 col-md-3 mb-4"><x-stat-card label="Belum Dibaca" :value="$unreadMessages" /></div>
    </div>

    <div class="row">
        <div class="col-6 col-md-3 mb-2"><x-stat-card label="Job Pending" :value="$pendingJobs" /></div>
        <div class="col-6 col-md-3 mb-2"><x-stat-card label="Job Gagal" :value="$failedJobs" /></div>
    </div>
</section>

<section class="section-block">
    <div class="row">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="pink-card p-4 p-lg-5 h-100">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="h4 mb-0">Status Cache</h2>
                    <form method="POST" action="{{ route('dashboard.cache.clear') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-pink">Bersihkan Cache</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        @foreach ($cacheStatus as $key => $ada)
                            <tr>
                                <td class="border-top-0 py-2"><code>{{ $key }}</code></td>
                                <td class="border-top-0 py-2 text-right">
                                    @if ($ada)
                                        <span class="status-pill status-pill-success">Tersimpan</span>
                                    @else
                                        <span class="status-pill status-pill-muted">Kosong</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row h-100">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="pink-card p-4 h-100 d-flex flex-column">
                        <h2 class="h5 mb-3">Skill Teratas</h2>
                        <ol class="pl-3 mb-4 small" style="color: var(--berry-700);">
                            @foreach ($topSkills as $skill)
                                <li class="mb-2"><strong>{{ $skill->name }}</strong> ({{ $skill->level }}%)</li>
                            @endforeach
                        </ol>
                        @if (Route::has('skills.index'))
                            <a href="{{ route('skills.index') }}" class="btn btn-sm btn-pink-outline mt-auto align-self-start">Kelola Skill</a>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="pink-card p-4 h-100">
                        <h2 class="h5 mb-3">Project per Kategori</h2>
                        <ul class="list-unstyled mb-0 small" style="color: var(--berry-700);">
                            @foreach ($categories as $category)
                                <li class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px dashed var(--pink-200);">
                                    <span>{{ $category->name }}</span>
                                    <span class="pink-badge">{{ $category->projects_count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <h2 class="h4 mb-3">Project Terbaru</h2>
    <div class="pink-table-wrap table-responsive">
        <table class="table">
            <thead>
                <tr><th>Judul</th><th>Kategori</th><th>Dibuat</th></tr>
            </thead>
            <tbody>
                @forelse ($latestProjects as $project)
                    <tr>
                        <td class="font-weight-semibold">{{ $project->title }}</td>
                        <td><span class="pink-badge">{{ $project->category?->name ?? '-' }}</span></td>
                        <td class="small" style="color: var(--berry-500);">{{ $project->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center py-4">Belum ada project.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
