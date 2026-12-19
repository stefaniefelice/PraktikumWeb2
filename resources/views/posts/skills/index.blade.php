@extends('layouts.app')

@section('title', 'Kelola Skill — Admin')

@section('content')
<div class="page-intro">
    <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
        <div>
            <span class="section-kicker">Admin</span>
            <h1 class="mb-0" style="font-size: 2.2rem;">Kelola Skill</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-pink-outline">Kembali ke Dashboard</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="pink-table-wrap table-responsive">
    <table class="table">
        <thead>
            <tr><th>Nama</th><th>Level</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach ($skills as $skill)
                <tr>
                    <td class="font-weight-semibold">{{ $skill->name }}</td>
                    <td style="min-width: 190px;">
                        <div class="d-flex align-items-center" style="gap: 0.75rem;">
                            <div class="pink-progress flex-grow-1">
                                <div class="pink-progress-bar" style="width: {{ min(100, max(0, (int) $skill->level)) }}%;"></div>
                            </div>
                            <span class="small font-weight-bold">{{ $skill->level }}%</span>
                        </div>
                    </td>
                    <td><a href="{{ route('skills.edit', $skill) }}" class="btn btn-sm btn-pink-outline">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
