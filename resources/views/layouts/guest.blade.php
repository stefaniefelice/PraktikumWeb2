<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Stefanie Felice — Portfolio') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-soft-pink">
    <div class="d-flex flex-column justify-content-center align-items-center min-vh-100 px-3 py-5">
        <a href="{{ route('home') }}" class="pink-brand mb-4">
            <span class="pink-brand-dot"></span>
            <span>Stefanie Felice</span>
        </a>

        <div class="pink-card w-100 p-4 p-md-5" style="max-width: 430px;">
            {{ $slot }}
        </div>

        <a href="{{ route('beranda') }}" class="small mt-4 font-weight-semibold">
            &larr; Kembali ke Beranda
        </a>
    </div>
</body>
</html>
