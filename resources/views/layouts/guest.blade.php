<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#FFFDF9">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Moneyflow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=nunito-sans:400,500,600,700|poppins:500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas text-ink antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <a href="/" class="flex items-center gap-2.5 rounded-[12px]">
                <span class="grid h-10 w-10 place-items-center rounded-[13px] bg-primary-soft font-display text-lg font-semibold text-[#5F4D96]">M</span>
                <span class="font-display text-xl font-semibold tracking-tight text-ink">Moneyflow</span>
            </a>
            <p class="mt-2 text-sm text-ink-muted">Keuangan lebih jelas, setiap hari.</p>

            <div class="card mt-8 w-full max-w-md p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
