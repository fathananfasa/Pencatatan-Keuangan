<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#FFFDF9">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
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
        <a href="#main-content" class="sr-only rounded-[12px] bg-primary px-4 py-3 font-semibold text-[#2F2745] focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lewati ke konten</a>

        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-line bg-surface">
                    <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main id="main-content" class="mx-auto w-full max-w-6xl px-4 pb-28 pt-8 sm:px-6 md:pb-12 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>