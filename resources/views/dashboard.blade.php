<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Moneyflow" title="Bulan ini">
            <x-slot:actions>
                <x-month-picker :month="$month" :options="$monthOptions" />
            </x-slot:actions>
        </x-page-header>
    </x-slot>

    <div class="grid gap-6" x-data="voiceRecorder">
        <section class="grid gap-4 sm:grid-cols-3" aria-label="Ringkasan bulan ini">
            <x-metric-card label="Pemasukan" :amount="\App\Support\Rupiah::format($incomeTotal)" tone="mint" />
            <x-metric-card label="Pengeluaran" :amount="\App\Support\Rupiah::format($expenseTotal)" tone="peach" />
            <x-metric-card label="Sisa" :amount="\App\Support\Rupiah::format($balance)" tone="lavender" :large="true" />
        </section>

        <section class="relative overflow-hidden rounded-[24px] border border-lavender bg-lavender p-6 sm:p-8" aria-labelledby="voice-heading">
            <div class="grid gap-6 sm:grid-cols-[1fr_auto] sm:items-center">
                <div class="max-w-xl">
                    <p class="eyebrow text-[#5F4D96]">Catat seketika</p>
                    <h2 id="voice-heading" class="mt-1.5 font-display text-2xl font-semibold tracking-tight text-[#3E325F] sm:text-3xl">Ucapkan pengeluaranmu</h2>
                    <p class="mt-3 text-sm leading-6 text-[#5D5279]">Contoh: “Belanja bulanan lima ratus tujuh tiga tiga ratus lima lima”.</p>
                </div>

                <button type="button" @click="status === 'listening' ? stop() : start()" :disabled="status === 'parsing' || status === 'saving'" class="grid h-20 w-20 shrink-0 place-items-center rounded-full bg-surface text-[#5F4D96] shadow-soft transition hover:-translate-y-0.5 hover:shadow-lg disabled:cursor-wait disabled:opacity-70 sm:h-24 sm:w-24" :aria-label="status === 'listening' ? 'Selesai merekam' : 'Mulai merekam pengeluaran'">
                    <x-icon name="mic" class="h-8 w-8 sm:h-9 sm:w-9" x-show="status !== 'listening'" />
                    <x-icon name="stop" class="h-8 w-8 sm:h-9 sm:w-9" x-show="status === 'listening'" x-cloak />
                </button>
            </div>

            <div class="mt-5 grid gap-2" aria-live="polite">
                <p x-show="status === 'listening'" class="text-sm font-medium text-[#5D5279]">Mendengarkan… tekan tombol lagi saat selesai berbicara.</p>
                <p x-show="status === 'listening' && transcript" x-text="'“' + transcript + '”'" class="rounded-[14px] border border-white/50 bg-surface/70 px-4 py-3 text-sm leading-6 text-ink"></p>
                <p x-show="status === 'parsing'" class="text-sm font-medium text-[#5D5279]">Membaca catatan…</p>
                <p x-show="error" class="flex items-start gap-2 rounded-[14px] border border-expense/30 bg-peach px-4 py-3 text-sm font-medium text-expense"><x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" /><span x-text="error"></span></p>
                <p x-show="!supported" class="flex items-start gap-2 rounded-[14px] border border-butter bg-butter/60 px-4 py-3 text-sm font-medium text-[#725616]"><x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" /><span>Browser ini belum mendukung input suara. Gunakan catatan manual.</span></p>
            </div>
        </section>

        <section x-show="status === 'review'" x-cloak class="card p-6 sm:p-8" aria-labelledby="voice-review-heading">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="eyebrow">Periksa dulu</p>
                    <h2 id="voice-review-heading" class="mt-1 font-display text-xl font-semibold text-ink">Sudah benar?</h2>
                </div>
                <span x-show="result?.unrecognized" class="pill bg-butter text-[#725616]"><x-icon name="alert" class="h-3.5 w-3.5" /> Perlu diperiksa</span>
            </div>

            <blockquote class="mt-5 rounded-[16px] border border-line bg-surface-muted p-4 text-sm italic leading-6 text-ink-muted" x-text="'“' + transcript + '”'"></blockquote>

            <form @submit.prevent="save" class="mt-6 grid gap-5">
                <div class="grid gap-2">
                    <label for="voice_category" class="field-label">Kategori</label>
                    <select id="voice_category" x-model="form.category_id" required class="input">
                        <option value="">Pilih kategori</option>
                        @foreach(auth()->user()->categories()->active()->get()->groupBy(fn ($category) => $category->type->label()) as $type => $categories)
                            <optgroup label="{{ $type }}">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <label for="voice_amount" class="field-label">Nominal</label>
                        <input id="voice_amount" type="number" min="1" max="1000000000000" x-model="form.amount" required class="input-lg">
                        <p class="field-help" x-text="form.amount ? 'Rp' + formattedAmount() : 'Nominal belum terbaca'"></p>
                    </div>
                    <div class="grid gap-2">
                        <label for="voice_date" class="field-label">Tanggal</label>
                        <input id="voice_date" type="date" x-model="form.occurred_at" required class="input">
                    </div>
                </div>

                <div class="grid gap-2">
                    <label for="voice_note" class="field-label">Catatan <span class="font-normal text-ink-muted">(opsional)</span></label>
                    <input id="voice_note" type="text" maxlength="255" x-model="form.note" class="input" placeholder="Tambahkan keterangan bila perlu">
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="cancel" class="btn-secondary">Batal</button>
                    <button type="submit" :disabled="status === 'saving'" class="btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        <span x-text="status === 'saving' ? 'Menyimpan…' : 'Simpan catatan'"></span>
                    </button>
                </div>
            </form>
        </section>

        <section class="card p-6 sm:p-8" aria-labelledby="pattern-heading">
            <div class="grid gap-8 sm:grid-cols-[1fr_260px] sm:items-center">
                <div>
                    <p class="eyebrow-expense">Pola pengeluaran</p>
                    <h2 id="pattern-heading" class="mt-1 section-title">Paling banyak keluar</h2>

                    <div class="mt-5 grid gap-1">
                        @forelse($topCategories as $category)
                            <div class="data-row">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $category['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-ink-muted">{{ $category['percentage'] }}% dari pengeluaran</p>
                                </div>
                                <span class="amount whitespace-nowrap text-sm font-semibold text-ink">{{ \App\Support\Rupiah::format($category['amount']) }}</span>
                            </div>
                        @empty
                            <p class="rounded-[14px] border border-line bg-surface-muted px-4 py-6 text-center text-sm text-ink-muted">Belum ada pengeluaran bulan ini.</p>
                        @endforelse
                    </div>
                </div>

                <div class="chart-frame">
                    <canvas data-chart="doughnut" data-target="top-categories-data" aria-label="Proporsi pengeluaran per kategori" role="img"></canvas>
                    <script id="top-categories-data" type="application/json">@json(['labels' => $topCategories->pluck('name'), 'values' => $topCategories->pluck('amount'), 'colors' => $topCategories->pluck('color')])</script>
                </div>
            </div>
        </section>

        <section class="card overflow-hidden" aria-labelledby="recent-heading">
            <div class="flex items-center justify-between gap-4 border-b border-line p-6">
                <h2 id="recent-heading" class="font-display text-lg font-semibold text-ink">Terakhir dicatat</h2>
                <a href="{{ route('transactions.index', ['month' => $month]) }}" class="inline-flex items-center gap-1.5 rounded-[10px] text-sm font-semibold text-[#5F4D96] transition hover:text-savings">
                    Lihat semua
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @forelse($recentTransactions as $transaction)
                <div class="flex items-center justify-between gap-4 border-b border-line px-6 py-4 last:border-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $transaction->type->value === 'income' ? 'bg-income' : 'bg-expense' }}"></span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ $transaction->category->name }}</p>
                            <p class="truncate text-xs text-ink-muted">{{ $transaction->occurred_at->translatedFormat('d M Y') }}{{ $transaction->note ? ' · '.$transaction->note : '' }}</p>
                        </div>
                    </div>
                    <x-amount :amount="$transaction->amount" :type="$transaction->type->value" signed class="text-sm" />
                </div>
            @empty
                <x-empty-state title="Belum ada catatan" description="Catat transaksi pertama agar pola keuanganmu mulai terlihat.">
                    <x-slot:action>
                        <a href="{{ route('transactions.create') }}" class="btn-primary mt-2">Catat sekarang</a>
                    </x-slot:action>
                </x-empty-state>
            @endforelse
        </section>

        <div class="flex justify-center">
            <a href="{{ route('transactions.create') }}" class="btn-secondary">
                <x-icon name="plus" class="h-4 w-4" />
                Catat manual
            </a>
        </div>
    </div>
</x-app-layout>
