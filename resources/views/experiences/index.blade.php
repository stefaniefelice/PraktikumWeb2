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

<h1>Pengalaman</h1>

<form action="{{ route('experiences.store') }}" method="POST" class="mb-4">
    @csrf
    <input type="text" name="position" class="form-control mb-2" placeholder="Posisi" value="{{ old('position') }}">
    <input type="text" name="company" class="form-control mb-2" placeholder="Perusahaan" value="{{ old('company') }}">
    <input type="text" name="period" class="form-control mb-2" placeholder="Periode (contoh: 2024 - 2025)" value="{{ old('period') }}">
    <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
</form>

<table class="table">
    <thead><tr><th>Posisi</th><th>Perusahaan</th><th>Periode</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($experiences as $item)
        <tr>
            <td><input form="edit-{{ $item->id }}" type="text" name="position" value="{{ $item->position }}" class="form-control form-control-sm"></td>
            <td><input form="edit-{{ $item->id }}" type="text" name="company" value="{{ $item->company }}" class="form-control form-control-sm"></td>
            <td><input form="edit-{{ $item->id }}" type="text" name="period" value="{{ $item->period }}" class="form-control form-control-sm"></td>
            <td>
                <form id="edit-{{ $item->id }}" action="{{ route('experiences.update', $item) }}" method="POST" style="display:inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                </form>
                <form action="{{ route('experiences.destroy', $item) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Hapus data ini?')">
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