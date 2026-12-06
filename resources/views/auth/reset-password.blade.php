<x-guest-layout>
    <div class="mb-6">
        <p class="eyebrow">Bantuan akun</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Atur ulang kata sandi</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Buat kata sandi baru untuk akunmu.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="grid gap-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="grid gap-2">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="password" value="Kata sandi baru" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi baru" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">Simpan kata sandi baru</x-primary-button>
    </form>
</x-guest-layout>
