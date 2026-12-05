<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-slate-900">Ubah transaksi</h2></x-slot>
    <div class="mx-auto grid max-w-2xl gap-6 px-4 py-8 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @include('transactions._form')
        </div>
    </div>
</x-app-layout>
