<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Catatan" title="Ubah transaksi">
            <x-slot:actions>
                <a href="{{ route('transactions.index') }}" class="btn-quiet">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot:actions>
        </x-page-header>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <div class="card p-6 sm:p-8">
            @include('transactions._form')
        </div>
    </div>
</x-app-layout>
