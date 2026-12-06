<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Catatan" title="Transaksi">
            <x-slot:actions>
                <a href="{{ route('transactions.create') }}" class="btn-primary w-full sm:w-auto">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat transaksi
                </a>
            </x-slot:actions>
        </x-page-header>
    </x-slot>

    <div class="grid gap-6">
        @if(session('status'))
            <div class="flex items-center gap-2 rounded-[14px] border border-mint bg-mint/60 px-4 py-3 text-sm font-semibold text-income" role="status">
                <x-icon name="check" class="h-4 w-4 shrink-0" />
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <x-metric-card label="Pemasukan bulan ini" :amount="\App\Support\Rupiah::format($summary['income'])" tone="mint" />
            <x-metric-card label="Pengeluaran bulan ini" :amount="\App\Support\Rupiah::format($summary['expense'])" tone="peach" />
        </div>

        <div class="card flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" class="flex items-center gap-3">
                <label for="month" class="text-sm font-semibold text-ink-muted">Bulan</label>
                <div class="relative">
                    <select id="month" name="month" onchange="this.form.submit()" class="input min-w-[11.5rem] appearance-none py-2.5 pl-10 pr-9 text-sm font-semibold">
                        @foreach($monthOptions as $value => $label)
                            <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-icon name="calendar" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-savings" />
                    <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
                </div>
                <input type="hidden" name="type" value="{{ $type }}">
            </form>

            <nav class="segmented" aria-label="Filter jenis transaksi">
                @foreach(['all' => 'Semua', 'expense' => 'Keluar', 'income' => 'Masuk'] as $value => $label)
                    <a href="{{ route('transactions.index', ['month' => $month, 'type' => $value]) }}" @if($type === $value) aria-current="page" @endif class="segmented-item {{ $type === $value ? 'segmented-item-active' : 'hover:text-ink' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="card overflow-hidden">
            @forelse($transactions as $transaction)
                <div class="flex flex-col gap-3 border-b border-line px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $transaction->type->value === 'income' ? 'bg-income' : 'bg-expense' }}"></span>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-ink">{{ $transaction->category->name }}</p>
                            <p class="truncate text-sm text-ink-muted">{{ $transaction->occurred_at->translatedFormat('d M Y') }}{{ $transaction->note ? ' · '.$transaction->note : '' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 pl-6 sm:justify-end sm:pl-0">
                        <x-amount :amount="$transaction->amount" :type="$transaction->type->value" signed />
                        <div class="flex items-center gap-1">
                            <a href="{{ route('transactions.edit', $transaction) }}" class="btn-quiet min-h-9 px-2.5 py-1.5">
                                <x-icon name="pencil" class="h-4 w-4" />
                                Ubah
                            </a>
                            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-quiet min-h-9 px-2.5 py-1.5 text-expense hover:bg-peach hover:text-expense">
                                    <x-icon name="trash" class="h-4 w-4" />
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada catatan" description="Mulai catat agar pengeluaranmu tidak hilang dari radar.">
                    <x-slot:action>
                        <a href="{{ route('transactions.create') }}" class="btn-primary mt-2">Catat sekarang</a>
                    </x-slot:action>
                </x-empty-state>
            @endforelse
        </div>

        @if($transactions->hasPages())
            <div class="rounded-[14px] border border-line bg-surface px-4 py-2">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
