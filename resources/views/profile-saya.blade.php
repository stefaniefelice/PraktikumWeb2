@extends('layouts.app')

@section('title', 'Profile Saya — Stefanie Felice')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8 col-lg-6">
        <div class="pink-card p-4 p-md-5 text-center">
            <div class="creative-avatar mx-auto mb-3">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="mb-2">
                <span class="pink-badge">{{ ucfirst(Auth::user()->role ?? 'user') }}</span>
            </div>
            <h1 class="h3 mb-4">Profile Saya</h1>

            <div class="text-left p-4" style="background: var(--pink-soft); border-radius: 16px; border: 1px solid var(--pink-200);">
                <div class="mb-3">
                    <span class="small font-weight-bold d-block" style="color: var(--berry-500);">Nama</span>
                    <span class="font-weight-semibold">{{ Auth::user()->name }}</span>
                </div>
                <div>
                    <span class="small font-weight-bold d-block" style="color: var(--berry-500);">Email</span>
                    <span class="font-weight-semibold">{{ Auth::user()->email }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
