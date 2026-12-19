@extends('layouts.app')

@section('title', 'Detail Pesan — Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="page-intro">
            <div class="d-flex flex-wrap align-items-end justify-content-between" style="gap: 1rem;">
                <div>
                    <span class="section-kicker">Pesan Pengunjung</span>
                    <h1 class="mb-0" style="font-size: 2.2rem;">Detail Pesan</h1>
                </div>
                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-pink-outline">&larr; Kembali</a>
            </div>
        </div>

        <div class="pink-card p-4 p-md-5">
            <div class="mb-4 pb-3" style="border-bottom: 1px dashed var(--pink-200);">
                <div class="small font-weight-bold mb-1" style="color: var(--berry-500);">Nama</div>
                <div class="h5 mb-0">{{ $contact->name }}</div>
            </div>
            <div class="row mb-4 pb-3" style="border-bottom: 1px dashed var(--pink-200);">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="small font-weight-bold mb-1" style="color: var(--berry-500);">Email</div>
                    <div>{{ $contact->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small font-weight-bold mb-1" style="color: var(--berry-500);">Dikirim</div>
                    <div>{{ $contact->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>
            <div class="mb-4 pb-3" style="border-bottom: 1px dashed var(--pink-200);">
                <div class="small font-weight-bold mb-1" style="color: var(--berry-500);">Subjek</div>
                <div class="font-weight-semibold">{{ $contact->subject ?: '-' }}</div>
            </div>
            <div>
                <div class="small font-weight-bold mb-2" style="color: var(--berry-500);">Pesan</div>
                <div class="p-4" style="background: var(--pink-soft); border-radius: 16px; border: 1px solid var(--pink-200); line-height: 1.75;">
                    {!! nl2br(e($contact->message)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
