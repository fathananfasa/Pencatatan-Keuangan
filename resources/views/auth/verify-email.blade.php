<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Verifikasi</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Periksa emailmu</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Klik tautan verifikasi yang kami kirim ke emailmu untuk mulai menggunakan Moneyflow.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-[14px] border border-mint bg-mint/60 px-4 py-3 text-sm font-semibold text-income" role="status">
            Tautan verifikasi baru sudah dikirim ke alamat emailmu.
        </div>
    @endif

    <div class="grid gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">Kirim ulang email verifikasi</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-quiet w-full">Keluar</button>
        </form>
    </div>
</x-guest-layout>
