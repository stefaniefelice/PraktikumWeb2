@extends('layouts.app')

@section('title', 'Pesan Masuk — Admin')

@section('content')
<div class="page-intro">
    <span class="section-kicker">Admin</span>
    <h1 class="mb-0" style="font-size: 2.2rem;">Pesan Masuk</h1>
</div>

<div class="pink-table-wrap table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th><th>Email</th><th>Subjek</th><th>Dikirim</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($contacts as $contact)
            <tr>
                <td class="font-weight-semibold">{{ $contact->name }}</td>
                <td class="small">{{ $contact->email }}</td>
                <td>{{ $contact->subject ?: '-' }}</td>
                <td class="small" style="color: var(--berry-500);">{{ $contact->created_at->format('d M Y H:i') }}</td>
                <td>
                    @if ($contact->is_read)
                        <span class="status-pill status-pill-success">Sudah dibaca</span>
                    @else
                        <span class="status-pill status-pill-danger">Belum dibaca</span>
                    @endif
                </td>
                <td><a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-pink-outline">Lihat</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada pesan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $contacts->links() }}
</div>
@endsection
