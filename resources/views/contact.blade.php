@extends('layouts.app')

@section('content')
<h1>Hubungi Saya</h1>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('contact.store') }}" method="POST">
    @csrf
    <div class="form-group mb-3">
        <label for="name">Nama</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
        @error('name') <p class="text-danger small">{{ $message }}</p> @enderror
    </div>

    <div class="form-group mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
        @error('email') <p class="text-danger small">{{ $message }}</p> @enderror
    </div>

    <div class="form-group mb-3">
        <label for="subject">Subjek</label>
        <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}">
        @error('subject') <p class="text-danger small">{{ $message }}</p> @enderror
    </div>

    <div class="form-group mb-3">
        <label for="message">Pesan</label>
        <textarea name="message" id="message" rows="5" class="form-control">{{ old('message') }}</textarea>
        @error('message') <p class="text-danger small">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
</form>
@endsection