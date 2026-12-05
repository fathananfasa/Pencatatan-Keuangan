<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-teal-600">Moneyflow</p><h2 class="text-2xl font-semibold text-slate-900">Laporan bulanan</h2></div>
            <x-month-picker :month="$month" :options="$monthOptions" />
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-emerald-50 p-5"><p class="text-sm text-emerald-700">Pemasukan</p><p class="mt-2 text-2xl font-bold text-emerald-800">{{ \App\Support\Rupiah::format($incomeTotal) }}</p></div>
            <div class="rounded-2xl bg-rose-50 p-5"><p class="text-sm text-rose-700">Pengeluaran</p><p class="mt-2 text-2xl font-bold text-rose-800">{{ \App\Support\Rupiah::format($expenseTotal) }}</p></div>
            <div class="rounded-2xl {{ $net < 0 ? 'bg-rose-700' : 'bg-slate-900' }} p-5 text-white"><p class="text-sm text-slate-300">Sisa bersih</p><p class="mt-2 text-2xl font-bold">{{ \App\Support\Rupiah::format($net) }}</p></div>
        </div>

        @if(!$hasData)
            <section class="rounded-3xl border border-slate-200 bg-white shadow-sm"><x-empty-state title="Belum ada transaksi" description="Belum ada pemasukan atau pengeluaran pada bulan ini." /></section>
        @else
            @php
                $renderRows = function ($rows, bool $compare = false) {
                    return $rows;
                };
            @endphp
            <section class="grid gap-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-[220px_1fr] sm:p-8">
                <div class="grid place-items-center"><canvas data-chart="doughnut" data-target="expense-chart-data" aria-label="Grafik pengeluaran per kategori"></canvas><script id="expense-chart-data" type="application/json">@json(['labels' => $expenseRows->pluck('name'), 'values' => $expenseRows->pluck('amount'), 'colors' => $expenseRows->pluck('color')])</script></div>
                <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-rose-600">Ke mana uang keluar</p><h3 class="mt-1 text-xl font-semibold text-slate-900">Pengeluaran per kategori</h3><div class="mt-5 grid gap-3">@foreach($expenseRows as $row)<div class="grid gap-2 border-b border-slate-100 pb-3 last:border-0 sm:grid-cols-[1fr_auto] sm:items-center"><div class="flex items-center gap-3"><span class="h-3 w-3 rounded-full" style="background-color: {{ $row['color'] }}"></span><span class="font-medium text-slate-700">{{ $row['name'] }}</span></div><div class="text-sm sm:text-right"><span class="font-semibold text-slate-800">{{ \App\Support\Rupiah::format($row['amount']) }}</span><span class="ml-2 text-slate-500">{{ $row['percentage'] }}%</span><span class="ml-2 text-xs {{ $row['change_percentage'] === null ? 'text-slate-400' : ($row['change_percentage'] <= 0 ? 'text-emerald-600' : 'text-rose-600') }}">@if($row['change_percentage'] === null)baru @else{{ $row['change_percentage'] > 0 ? '+' : '' }}{{ number_format($row['change_percentage'], 1, ',', '.') }}% vs {{ \Carbon\CarbonImmutable::parse($previousMonth.'-01')->translatedFormat('M') }}@endif</span></div></div>@endforeach</div></div>
            </section>

            <section class="grid gap-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-[220px_1fr] sm:p-8">
                <div class="grid place-items-center"><canvas data-chart="doughnut" data-target="income-chart-data" aria-label="Grafik pemasukan per kategori"></canvas><script id="income-chart-data" type="application/json">@json(['labels' => $incomeRows->pluck('name'), 'values' => $incomeRows->pluck('amount'), 'colors' => $incomeRows->pluck('color')])</script></div>
                <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-emerald-600">Dari mana uang masuk</p><h3 class="mt-1 text-xl font-semibold text-slate-900">Pemasukan per kategori</h3><div class="mt-5 grid gap-3">@foreach($incomeRows as $row)<div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3 last:border-0"><div class="flex items-center gap-3"><span class="h-3 w-3 rounded-full" style="background-color: {{ $row['color'] }}"></span><span class="font-medium text-slate-700">{{ $row['name'] }}</span></div><div class="text-sm"><span class="font-semibold text-slate-800">{{ \App\Support\Rupiah::format($row['amount']) }}</span><span class="ml-2 text-slate-500">{{ $row['percentage'] }}%</span></div></div>@endforeach</div></div>
            </section>
        @endif
    </div>
</x-app-layout>
