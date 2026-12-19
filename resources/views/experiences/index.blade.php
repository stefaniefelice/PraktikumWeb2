@extends('layouts.app')

@section('title', 'Kelola Pengalaman — Admin')

@section('content')
<div class="page-intro">
    <span class="section-kicker">Admin</span>
    <h1 class="mb-0" style="font-size: 2.2rem;">Pengalaman</h1>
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
    <form action="{{ route('experiences.store') }}" method="POST">
        @csrf
        <div class="form-row align-items-center">
            <div class="col-md-4 mb-3 mb-md-0">
                <input type="text" name="position" class="form-control" placeholder="Posisi" value="{{ old('position') }}">
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <input type="text" name="company" class="form-control" placeholder="Perusahaan" value="{{ old('company') }}">
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
                <input type="text" name="period" class="form-control" placeholder="Periode (2024 - 2025)" value="{{ old('period') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-pink btn-block">Tambah</button>
            </div>
        </div>
    </form>
</div>

<div class="pink-table-wrap table-responsive">
    <table class="table">
        <thead><tr><th>Posisi</th><th>Perusahaan</th><th>Periode</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($experiences as $item)
            <tr>
                <td><input form="edit-{{ $item->id }}" type="text" name="position" value="{{ $item->position }}" class="form-control form-control-sm"></td>
                <td><input form="edit-{{ $item->id }}" type="text" name="company" value="{{ $item->company }}" class="form-control form-control-sm"></td>
                <td><input form="edit-{{ $item->id }}" type="text" name="period" value="{{ $item->period }}" class="form-control form-control-sm"></td>
                <td>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 0.4rem;">
                        <form id="edit-{{ $item->id }}" action="{{ route('experiences.update', $item) }}" method="POST" class="m-0">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-pink-outline">Simpan</button>
                        </form>
                        <form action="{{ route('experiences.destroy', $item) }}" method="POST" class="m-0"
                              onsubmit="return confirm('Hapus data ini?')">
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
