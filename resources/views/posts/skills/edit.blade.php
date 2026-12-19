@extends('layouts.app')

@section('title', 'Edit Skill — Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="page-intro">
            <span class="section-kicker">Perbarui Skill</span>
            <h1 class="mb-0" style="font-size: 2.2rem;">Edit Skill</h1>
        </div>

        <div class="pink-card p-4 p-md-5">
            <form action="{{ route('skills.update', $skill) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-4">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $skill->name) }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="level">Level (0-100)</label>
                    <input type="number" id="level" name="level" class="form-control" value="{{ old('level', $skill->level) }}">
                    @error('level')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex align-items-center" style="gap: 0.7rem;">
                    <button type="submit" class="btn btn-pink">Update</button>
                    <a href="{{ route('skills.index') }}" class="btn btn-pink-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
