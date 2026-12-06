<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <p class="eyebrow">Selamat datang</p>
        <h1 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">Masuk</h1>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Lanjutkan mencatat pemasukan dan pengeluaranmu.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="grid gap-5">
        @csrf

        <div class="grid gap-2">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2.5 text-sm text-ink-muted">
            <input id="remember_me" type="checkbox" class="rounded border-line text-primary focus:ring-primary" name="remember">
            Ingat saya
        </label>

        <x-primary-button class="w-full">Masuk</x-primary-button>

        <div class="flex flex-col gap-2 text-center text-sm">
            @if (Route::has('password.request'))
                <a class="font-semibold text-[#5F4D96] underline-offset-4 hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
            @if (Route::has('register'))
                <p class="text-ink-muted">Belum punya akun? <a class="font-semibold text-[#5F4D96] underline-offset-4 hover:underline" href="{{ route('register') }}">Daftar</a></p>
            @endif
        </div>
    </form>
</x-guest-layout>
