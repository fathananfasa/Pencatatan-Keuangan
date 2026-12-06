<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FFFDF9">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito-sans:400,500,600,700|poppins:500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Moneyflow — Catat keuangan tanpa ribet</title>
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <header class="mx-auto flex w-full max-w-6xl items-center justify-between gap-6 px-4 py-5 sm:px-6 lg:px-8">
        <a href="/" class="flex items-center gap-2.5 rounded-[12px]">
            <span class="grid h-10 w-10 place-items-center rounded-[13px] bg-primary-soft font-display text-lg font-semibold text-[#5F4D96]">M</span>
            <span class="font-display text-xl font-semibold tracking-tight text-ink">Moneyflow</span>
        </a>
        <nav class="flex items-center gap-2" aria-label="Navigasi halaman">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Buka dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-quiet">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary">Mulai gratis</a>
                @endif
            @endauth
        </nav>
    </header>

    <main class="mx-auto grid w-full max-w-6xl gap-12 px-4 pb-16 pt-10 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-16 lg:px-8 lg:pb-24 lg:pt-16">
        <section>
            <p class="eyebrow">Catat seketika</p>
            <h1 class="mt-3 max-w-xl font-display text-4xl font-semibold leading-[1.12] tracking-tight text-ink sm:text-5xl">Keuangan lebih jelas, tanpa ribet mencatat.</h1>
            <p class="mt-5 max-w-lg text-base leading-7 text-ink-muted">Ucapkan pengeluaranmu, atau catat manual. Moneyflow merapikan pemasukan, pengeluaran, dan sisa bulan ini dalam satu tempat.</p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-primary w-full sm:w-auto">
                    <x-icon name="mic" class="h-4 w-4" />
                    Mulai catat
                </a>
                <a href="{{ auth()->check() ? route('reports.index') : route('login') }}" class="btn-secondary w-full sm:w-auto">
                    Lihat laporan
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-10 grid max-w-lg gap-4 sm:grid-cols-3">
                <div class="rounded-[18px] border border-mint bg-mint/65 p-4">
                    <p class="text-xs font-semibold text-income/85">Pemasukan</p>
                    <p class="amount mt-1.5 text-lg font-semibold text-income">Rp8.500.000</p>
                </div>
                <div class="rounded-[18px] border border-peach bg-peach/70 p-4">
                    <p class="text-xs font-semibold text-expense/85">Pengeluaran</p>
                    <p class="amount mt-1.5 text-lg font-semibold text-expense">Rp4.275.000</p>
                </div>
                <div class="rounded-[18px] border border-lavender bg-lavender p-4">
                    <p class="text-xs font-semibold text-[#5F4D96]/75">Sisa</p>
                    <p class="amount mt-1.5 text-lg font-semibold text-[#4D3D7D]">Rp4.225.000</p>
                </div>
            </div>
            <p class="mt-3 text-xs text-ink-muted">Gambaran ringkasan bulanan. Data di aplikasi mengikuti catatanmu sendiri.</p>
        </section>

        <section class="relative" aria-label="Gambaran antarmuka Moneyflow">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-8 w-8 place-items-center rounded-[10px] bg-primary-soft font-display text-sm font-semibold text-[#5F4D96]">M</span>
                        <span class="font-display text-sm font-semibold">Bulan ini</span>
                    </div>
                    <span class="pill bg-surface-muted text-ink-muted">Desember 2026</span>
                </div>

                <div class="grid gap-4 p-5">
                    <div class="rounded-[20px] border border-lavender bg-lavender p-5">
                        <p class="text-sm font-semibold text-[#5F4D96]/75">Sisa bulan ini</p>
                        <p class="amount mt-1.5 text-3xl font-semibold text-[#4D3D7D]">Rp4.225.000</p>
                        <div class="mt-4 flex flex-wrap gap-4 text-sm">
                            <span class="text-income">Masuk <span class="amount font-semibold">Rp8.500.000</span></span>
                            <span class="text-expense">Keluar <span class="amount font-semibold">Rp4.275.000</span></span>
                        </div>
                    </div>

                    <div class="rounded-[20px] border border-line bg-surface-muted p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-savings">Catat seketika</p>
                                <p class="mt-1 font-display text-lg font-semibold">Ucapkan pengeluaranmu</p>
                            </div>
                            <span class="grid h-14 w-14 place-items-center rounded-full bg-surface text-[#5F4D96] shadow-soft">
                                <x-icon name="mic" class="h-6 w-6" />
                            </span>
                        </div>
                        <p class="mt-4 rounded-[12px] border border-line bg-surface px-4 py-3 text-sm text-ink-muted">“Belanja bulanan lima ratus tujuh tiga tiga ratus lima lima”</p>
                    </div>

                    <div class="rounded-[20px] border border-line p-5">
                        <div class="flex items-center justify-between">
                            <p class="font-display text-sm font-semibold">Terakhir dicatat</p>
                            <span class="text-xs font-semibold text-[#5F4D96]">Lihat semua</span>
                        </div>
                        <div class="mt-3 grid gap-3 text-sm">
                            <div class="flex items-center justify-between gap-4">
                                <span class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-expense"></span>Makanan</span>
                                <span class="amount font-semibold text-expense">-Rp35.000</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="flex items-center gap-2.5"><span class="h-2 w-2 rounded-full bg-income"></span>Gaji</span>
                                <span class="amount font-semibold text-income">+Rp8.500.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line bg-surface">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-4 py-6 text-sm text-ink-muted sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>Moneyflow — catatan keuangan pribadi.</p>
            <p>Dibuat untuk pencatatan yang lebih tenang.</p>
        </div>
    </footer>
</body>
</html>
