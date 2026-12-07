<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FFFDF9">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Cuanlog') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito-sans:400,500,600,700|poppins:500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-canvas text-ink antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="/" class="flex items-center gap-2.5 rounded-[12px]">              
              <img src="{{ asset('images/cuanlog-logo.webp') }}" alt="Cuanlog" class="h-12 w-auto object-contain">
        </a>
        <p class="mt-2 text-sm text-ink-muted">Keuangan lebih jelas, setiap hari.</p>

        <div class="card mt-8 w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</body>

</html>