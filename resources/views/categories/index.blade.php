@extends('layouts.app')

@section('content')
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

<h1>Kategori</h1>

<form action="{{ route('categories.store') }}" method="POST" class="mb-4">
    @csrf
    <div class="form-group mb-2">
        <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" value="{{ old('name') }}">
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
</form>

<table class="table">
    <thead><tr><th>Nama</th><th>Jumlah Project</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($categories as $category)
        <tr>
            <td>
                <input form="edit-{{ $category->id }}" type="text" name="name"
                       value="{{ $category->name }}" class="form-control form-control-sm">
            </td>
            <td>{{ $category->projects_count }}</td>
            <td>
                <form id="edit-{{ $category->id }}" action="{{ route('categories.update', $category) }}"
                      method="POST" style="display:inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                </form>
                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                      style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection