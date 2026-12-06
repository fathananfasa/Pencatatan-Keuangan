<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Moneyflow" title="Laporan bulanan">
            <x-slot:actions>
                <x-month-picker :month="$month" :options="$monthOptions" />
            </x-slot:actions>
        </x-page-header>
    </x-slot>

    <div class="grid gap-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-metric-card label="Pemasukan" :amount="\App\Support\Rupiah::format($incomeTotal)" tone="mint" />
            <x-metric-card label="Pengeluaran" :amount="\App\Support\Rupiah::format($expenseTotal)" tone="peach" />
            <x-metric-card label="Sisa bersih" :amount="\App\Support\Rupiah::format($net)" tone="lavender" :large="true" />
        </div>

        @if(!$hasData)
            <section class="card">
                <x-empty-state title="Belum ada transaksi" description="Belum ada pemasukan atau pengeluaran pada bulan ini." />
            </section>
        @else
            <section class="card p-6 sm:p-8" aria-labelledby="expense-breakdown-heading">
                <div class="grid gap-8 sm:grid-cols-[240px_1fr] sm:items-center">
                    <div class="chart-frame">
                        <canvas data-chart="doughnut" data-target="expense-chart-data" aria-label="Grafik pengeluaran per kategori" role="img"></canvas>
                        <script id="expense-chart-data" type="application/json">@json(['labels' => $expenseRows->pluck('name'), 'values' => $expenseRows->pluck('amount'), 'colors' => $expenseRows->pluck('color')])</script>
                    </div>

                    <div>
                        <p class="eyebrow-expense">Ke mana uang keluar</p>
                        <h2 id="expense-breakdown-heading" class="mt-1 section-title">Pengeluaran per kategori</h2>

                        <div class="mt-5 grid gap-1">
                            @foreach($expenseRows as $row)
                                <div class="data-row">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="legend-dot" style="background-color: {{ $row['color'] }}"></span>
                                        <span class="truncate text-sm font-semibold text-ink">{{ $row['name'] }}</span>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <p class="amount text-sm font-semibold text-ink">{{ \App\Support\Rupiah::format($row['amount']) }}</p>
                                        <p class="mt-0.5 text-xs text-ink-muted">
                                            {{ $row['percentage'] }}%
                                            @if($row['change_percentage'] === null)
                                                <span class="ml-1 rounded-full bg-surface-muted px-1.5 py-0.5 text-[10px] font-semibold text-ink-muted">baru</span>
                                            @else
                                                <span class="ml-1 font-semibold {{ $row['change_percentage'] <= 0 ? 'text-income' : 'text-expense' }}">{{ $row['change_percentage'] > 0 ? '+' : '' }}{{ number_format($row['change_percentage'], 1, ',', '.') }}% vs {{ \Carbon\CarbonImmutable::parse($previousMonth.'-01')->translatedFormat('M') }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="card p-6 sm:p-8" aria-labelledby="income-breakdown-heading">
                <div class="grid gap-8 sm:grid-cols-[240px_1fr] sm:items-center">
                    <div class="chart-frame">
                        <canvas data-chart="doughnut" data-target="income-chart-data" aria-label="Grafik pemasukan per kategori" role="img"></canvas>
                        <script id="income-chart-data" type="application/json">@json(['labels' => $incomeRows->pluck('name'), 'values' => $incomeRows->pluck('amount'), 'colors' => $incomeRows->pluck('color')])</script>
                    </div>

                    <div>
                        <p class="eyebrow-income">Dari mana uang masuk</p>
                        <h2 id="income-breakdown-heading" class="mt-1 section-title">Pemasukan per kategori</h2>

                        <div class="mt-5 grid gap-1">
                            @foreach($incomeRows as $row)
                                <div class="data-row">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="legend-dot" style="background-color: {{ $row['color'] }}"></span>
                                        <span class="truncate text-sm font-semibold text-ink">{{ $row['name'] }}</span>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <p class="amount text-sm font-semibold text-ink">{{ \App\Support\Rupiah::format($row['amount']) }}</p>
                                        <p class="mt-0.5 text-xs text-ink-muted">{{ $row['percentage'] }}%</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
