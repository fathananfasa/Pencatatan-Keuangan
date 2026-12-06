<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Bantuan akun</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Lupa kata sandi?</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Masukkan email akunmu. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="grid gap-5">
        @csrf

        <div class="grid gap-2">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Kirim tautan reset</x-primary-button>

        <p class="text-center text-sm text-ink-muted"><a class="font-semibold text-[#5F4D96] underline-offset-4 hover:underline" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </form>
</x-guest-layout>
