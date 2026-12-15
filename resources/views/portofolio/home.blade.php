@extends('layouts.app')

@section('content')
<h1>Beranda Portofolio (Production)</h1>

<h4>Project Unggulan</h4>
<div class="row mb-4">
    @forelse ($featured as $project)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                         alt="{{ $project->title }}" class="card-img-top img-fluid">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $project->title }}</h5>
                    <p class="text-muted small">{{ $project->category?->name ?? '-' }}</p>
                    <a href="{{ route('portfolio.show', $project) }}">Lihat detail</a>                </div>
            </div>
        </div>
    @empty
        <p>Belum ada project unggulan.</p>
    @endforelse
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <h4>Skill</h4>
        <ul>
            @foreach ($skills as $skill)
                <li>{{ $skill->name }} ({{ $skill->level }}%)</li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-6">
        <h4>Kategori</h4>
        <ul>
            @foreach ($categories as $category)
                <li>{{ $category->name }}</li>
            @endforeach
        </ul>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <h4>Pengalaman</h4>
        <ul>
            @foreach ($experiences as $item)
                <li>{{ $item->position }} - {{ $item->company }} ({{ $item->period }})</li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-6">
        <h4>Pendidikan</h4>
        <ul>
            @foreach ($educations as $item)
                <li>{{ $item->institution }} - {{ $item->major }} ({{ $item->period }})</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection