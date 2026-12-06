<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Akun" title="Profil">
            <x-slot:description>Kelola nama, email, kata sandi, dan sesi akunmu.</x-slot:description>
        </x-page-header>
    </x-slot>

    <div class="mx-auto grid max-w-2xl gap-6">
        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card border-expense/20 p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>

        <div class="flex flex-col gap-4 rounded-[22px] border border-line bg-surface p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-display text-lg font-semibold text-ink">Keluar dari akun</h2>
                <p class="mt-1 text-sm text-ink-muted">Akhiri sesi ini di perangkat ini.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-danger w-full sm:w-auto">
                    <x-icon name="logout" class="h-4 w-4" />
                    Keluar
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
