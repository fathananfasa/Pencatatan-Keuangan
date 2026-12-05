<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-teal-600">Catatan</p><h2 class="text-2xl font-semibold text-slate-900">Transaksi</h2></div>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800">+ Catat transaksi</a>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-8 sm:px-6 lg:px-8">
        @if(session('status'))<div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>@endif
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-emerald-50 p-5"><p class="text-sm text-emerald-700">Pemasukan bulan ini</p><p class="mt-2 text-2xl font-bold text-emerald-800">Rp{{ number_format($summary['income'], 0, ',', '.') }}</p></div>
            <div class="rounded-2xl bg-rose-50 p-5"><p class="text-sm text-rose-700">Pengeluaran bulan ini</p><p class="mt-2 text-2xl font-bold text-rose-800">Rp{{ number_format($summary['expense'], 0, ',', '.') }}</p></div>
        </div>
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" class="flex items-center gap-3"><label for="month" class="text-sm font-medium text-slate-600">Bulan</label><input id="month" name="month" type="month" value="{{ $month }}" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500"><input type="hidden" name="type" value="{{ $type }}"></form>
            <nav class="flex gap-1 rounded-xl bg-slate-100 p-1 text-sm font-semibold">
                @foreach(['all' => 'Semua', 'expense' => 'Keluar', 'income' => 'Masuk'] as $value => $label)<a href="{{ route('transactions.index', ['month' => $month, 'type' => $value]) }}" class="rounded-lg px-3 py-2 {{ $type === $value ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500' }}">{{ $label }}</a>@endforeach
            </nav>
        </div>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @forelse($transactions as $transaction)
                <div class="flex flex-col gap-3 border-b border-slate-100 p-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3"><div class="mt-1 h-2.5 w-2.5 rounded-full {{ $transaction->type->value === 'income' ? 'bg-emerald-500' : 'bg-rose-500' }}"></div><div><p class="font-semibold text-slate-800">{{ $transaction->category->name }}</p><p class="text-sm text-slate-500">{{ $transaction->occurred_at->translatedFormat('d M Y') }}{{ $transaction->note ? ' · '.$transaction->note : '' }}</p></div></div>
                    <div class="flex items-center justify-between gap-4 sm:justify-end"><p class="font-bold {{ $transaction->type->value === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $transaction->type->value === 'income' ? '+' : '-' }}Rp{{ number_format($transaction->amount, 0, ',', '.') }}</p><div class="flex gap-2"><a href="{{ route('transactions.edit', $transaction) }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700">Ubah</a><form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus catatan ini?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-rose-600 hover:text-rose-800">Hapus</button></form></div></div>
                </div>
            @empty
                <div class="grid place-items-center gap-2 px-6 py-16 text-center"><p class="text-lg font-semibold text-slate-800">Belum ada catatan</p><p class="text-sm text-slate-500">Mulai catat agar pengeluaran Anda tidak hilang dari radar.</p><a href="{{ route('transactions.create') }}" class="mt-3 rounded-xl bg-teal-700 px-4 py-3 text-sm font-semibold text-white">Catat sekarang</a></div>
            @endforelse
        </div>
        {{ $transactions->links() }}
    </div>
</x-app-layout>
