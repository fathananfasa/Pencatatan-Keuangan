<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Akun baru</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Daftar</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Buat akun untuk mulai mencatat keuangan.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="grid gap-5">
        @csrf

        <div class="grid gap-2">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">Daftar</x-primary-button>

        <p class="text-center text-sm text-ink-muted">Sudah punya akun? <a class="font-semibold text-[#5F4D96] underline-offset-4 hover:underline" href="{{ route('login') }}">Masuk</a></p>
    </form>
</x-guest-layout>
