@extends('layouts.app')

@section('content')
<h1>Pesan Masuk</h1>

<table class="table">
    <thead>
        <tr>
            <th>Nama</th><th>Email</th><th>Subjek</th><th>Dikirim</th><th>Status</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($contacts as $contact)
        <tr>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->subject ?: '-' }}</td>
            <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
            <td>
                @if ($contact->is_read)
                    <span style="background:#28a745;color:#fff;padding:2px 8px;border-radius:10px;font-size:.8em;">Sudah dibaca</span>
                @else
                    <span style="background:#dc3545;color:#fff;padding:2px 8px;border-radius:10px;font-size:.8em;">Belum dibaca</span>
                @endif
            </td>
            <td><a href="{{ route('contacts.show', $contact) }}">Lihat</a></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada pesan.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $contacts->links() }}
@endsection