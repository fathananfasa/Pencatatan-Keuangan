<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Moneyflow — Catat keuangan tanpa ribet</title>
</head>
<body class="min-h-screen bg-teal-950 text-white">
    <main class="mx-auto flex min-h-screen max-w-5xl items-center px-6 py-12 sm:px-10">
        <section class="grid w-full gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
            <div><p class="text-sm font-semibold uppercase tracking-[0.2em] text-teal-300">Moneyflow</p><h1 class="mt-5 max-w-xl text-4xl font-bold tracking-tight sm:text-6xl">Keuangan lebih jelas, setiap hari.</h1><p class="mt-6 max-w-lg text-lg leading-8 text-teal-100">Catat pemasukan dan pengeluaran lewat ketikan atau suara, lalu lihat ke mana uangmu pergi.</p><a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="mt-8 inline-flex rounded-2xl bg-white px-6 py-4 font-semibold text-teal-900 shadow-xl transition hover:-translate-y-0.5">Mulai catat <span class="ml-3" aria-hidden="true">→</span></a></div>
            <div class="rounded-[2rem] border border-teal-700 bg-teal-900/70 p-6 shadow-2xl sm:p-8"><div class="flex items-center justify-between border-b border-teal-700 pb-5"><span class="font-semibold">Ringkasan bulan ini</span><span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-200">Teratur</span></div><div class="mt-6 grid gap-4"><div class="rounded-2xl bg-emerald-400/10 p-5"><p class="text-sm text-emerald-200">Pemasukan</p><p class="mt-2 text-3xl font-bold">Rp8.500.000</p></div><div class="rounded-2xl bg-rose-400/10 p-5"><p class="text-sm text-rose-200">Pengeluaran</p><p class="mt-2 text-3xl font-bold">Rp4.275.000</p></div></div></div>
        </section>
    </main>
</body>
</html>
