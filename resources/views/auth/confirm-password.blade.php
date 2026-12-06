<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Area aman</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Konfirmasi kata sandi</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Masukkan kata sandi sebelum melanjutkan ke area ini.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="grid gap-5">
        @csrf

        <div class="grid gap-2">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full">Konfirmasi</x-primary-button>
    </form>
</x-guest-layout>
