<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Catatan" title="Catat transaksi">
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
            <p class="mb-6 text-sm leading-6 text-ink-muted">Masukkan pemasukan atau pengeluaran. Jenis transaksi mengikuti kategori yang dipilih.</p>
            @include('transactions._form')
        </div>
    </div>
</x-app-layout>
