@extends('layouts.app')

@section('title', 'Hubungi Saya — Stefanie Felice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-intro">
            <span class="section-kicker">Kontak</span>
            <h1 class="mb-2" style="font-size: 2.35rem;">Hubungi Saya</h1>
            <p class="mb-0" style="color: var(--berry-700);">
                Tertarik berdiskusi tentang desain, proyek web, atau kolaborasi? Kirim pesan melalui form di bawah ini.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="pink-card p-4 p-md-5">
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group mb-4">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nama lengkap Anda" value="{{ old('name') }}">
                    @error('name') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}">
                    @error('email') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="subject">Subjek</label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="Topik pesan (opsional)" value="{{ old('subject') }}">
                    @error('subject') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="message">Pesan</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                    @error('message') <p class="text-danger small mt-1 mb-0">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-pink">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection
