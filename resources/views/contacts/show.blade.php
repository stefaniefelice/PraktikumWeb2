@extends('layouts.app')

@section('content')
<h1>Detail Pesan</h1>

<table class="table">
    <tr><th style="width:150px">Nama</th><td>{{ $contact->name }}</td></tr>
    <tr><th>Email</th><td>{{ $contact->email }}</td></tr>
    <tr><th>Subjek</th><td>{{ $contact->subject ?: '-' }}</td></tr>
    <tr><th>Dikirim</th><td>{{ $contact->created_at->format('d M Y H:i') }}</td></tr>
    <tr><th>Pesan</th><td>{!! nl2br(e($contact->message)) !!}</td></tr>
</table>

<a href="{{ route('contacts.index') }}" class="btn btn-secondary">Kembali</a>
@endsection