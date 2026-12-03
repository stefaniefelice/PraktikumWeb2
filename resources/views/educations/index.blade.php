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

<h1>Pendidikan</h1>

<form action="{{ route('educations.store') }}" method="POST" class="mb-4">
    @csrf
    <input type="text" name="institution" class="form-control mb-2" placeholder="Institusi" value="{{ old('institution') }}">
    <input type="text" name="major" class="form-control mb-2" placeholder="Jurusan" value="{{ old('major') }}">
    <input type="text" name="period" class="form-control mb-2" placeholder="Periode (contoh: 2023 - sekarang)" value="{{ old('period') }}">
    <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
</form>

<table class="table">
    <thead><tr><th>Institusi</th><th>Jurusan</th><th>Periode</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($educations as $item)
        <tr>
            <td><input form="edit-{{ $item->id }}" type="text" name="institution" value="{{ $item->institution }}" class="form-control form-control-sm"></td>
            <td><input form="edit-{{ $item->id }}" type="text" name="major" value="{{ $item->major }}" class="form-control form-control-sm"></td>
            <td><input form="edit-{{ $item->id }}" type="text" name="period" value="{{ $item->period }}" class="form-control form-control-sm"></td>
            <td>
                <form id="edit-{{ $item->id }}" action="{{ route('educations.update', $item) }}" method="POST" style="display:inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                </form>
                <form action="{{ route('educations.destroy', $item) }}" method="POST" style="display:inline"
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