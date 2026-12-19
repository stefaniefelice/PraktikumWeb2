@extends('layouts.app')

@section('title', 'Kelola Kategori — Admin')

@section('content')
<div class="page-intro">
    <span class="section-kicker">Admin</span>
    <h1 class="mb-0" style="font-size: 2.2rem;">Kategori</h1>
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

<div class="pink-card p-4 mb-5">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="form-row align-items-center">
            <div class="col-md-9 mb-3 mb-md-0">
                <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" value="{{ old('name') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-pink btn-block">Tambah</button>
            </div>
        </div>
    </form>
</div>

<div class="pink-table-wrap table-responsive">
    <table class="table">
        <thead><tr><th>Nama</th><th>Jumlah Project</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($categories as $category)
            <tr>
                <td>
                    <input form="edit-{{ $category->id }}" type="text" name="name"
                           value="{{ $category->name }}" class="form-control form-control-sm">
                </td>
                <td><span class="pink-badge">{{ $category->projects_count }}</span></td>
                <td>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
                        <form id="edit-{{ $category->id }}" action="{{ route('categories.update', $category) }}"
                              method="POST" class="m-0">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-pink-outline">Simpan</button>
                        </form>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                              class="m-0" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
