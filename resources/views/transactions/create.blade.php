<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-slate-900">Catat transaksi</h2></x-slot>
    <div class="mx-auto grid max-w-2xl gap-6 px-4 py-8 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="mb-6 text-sm text-slate-500">Masukkan pemasukan atau pengeluaran Anda.</p>
            @include('transactions._form')
        </div>
    </div>
</x-app-layout>
