<section>
    <header>
        <h2 class="font-display text-lg font-semibold text-ink">Informasi profil</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">Perbarui nama dan alamat email akunmu.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 grid gap-5">
        @csrf
        @method('patch')

        <div class="grid gap-2">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="rounded-[14px] border border-butter bg-butter/50 px-4 py-3 text-sm leading-6 text-[#725616]">
                    <p>Alamat email belum diverifikasi.</p>
                    <button form="send-verification" class="mt-1 font-semibold underline underline-offset-4">Kirim ulang email verifikasi.</button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-semibold text-income">Tautan verifikasi baru sudah dikirim.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-semibold text-income" role="status">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
