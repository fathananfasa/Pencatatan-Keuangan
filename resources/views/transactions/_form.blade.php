@php($isEdit = isset($transaction))
@php($initialCategoryId = old('category_id', $transaction->category_id ?? ''))
@php($initialType = isset($transaction) ? $transaction->type->value : ($categories->firstWhere('id', $initialCategoryId)?->type->value ?? 'expense'))

<form
    method="POST"
    action="{{ $isEdit ? route('transactions.update', $transaction) : route('transactions.store') }}"
    x-data="{
        amount: '{{ old('amount', $transaction->amount ?? '') }}',
        type: '{{ $initialType }}',
        category: '{{ $initialCategoryId }}',
        setType(value) {
            this.type = value;
            this.$nextTick(() => this.applyCategoryFilter());
        },
        applyCategoryFilter() {
            const select = this.$refs.category;
            if (!select) return;

            Array.from(select.options).forEach((option) => {
                if (!option.dataset.type) return;
                option.hidden = option.dataset.type !== this.type;
            });

            const selected = select.selectedOptions[0];
            if (selected && selected.dataset.type && selected.dataset.type !== this.type) {
                this.category = '';
            }
        },
    }"
    x-init="applyCategoryFilter()"
    class="grid gap-6"
>
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <fieldset class="grid gap-2">
        <legend class="field-label">Jenis transaksi</legend>
        <div class="grid grid-cols-2 gap-1 rounded-[14px] bg-surface-muted p-1 text-sm font-semibold">
            <button type="button" @click="setType('expense')" :class="type === 'expense' ? 'bg-peach text-expense shadow-sm' : 'text-ink-muted hover:text-ink'" class="min-h-11 rounded-[10px] px-4 py-2.5 transition">Pengeluaran</button>
            <button type="button" @click="setType('income')" :class="type === 'income' ? 'bg-mint text-income shadow-sm' : 'text-ink-muted hover:text-ink'" class="min-h-11 rounded-[10px] px-4 py-2.5 transition">Pemasukan</button>
        </div>
    </fieldset>

    <div class="grid gap-2">
        <x-input-label for="amount_display" value="Nominal" />
        <div class="relative">
            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 font-display text-lg font-semibold text-ink-muted">Rp</span>
            <input id="amount_display" type="text" inputmode="numeric" x-model="amount" @input="amount = amount.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')" placeholder="573.355" required class="input-lg pl-12">
        </div>
        <input type="hidden" name="amount" :value="amount.replace(/\./g, '')">
        <p class="field-help" x-text="amount ? 'Nominal yang dicatat: Rp' + amount : 'Masukkan nominal tanpa titik.'"></p>
        <x-input-error :messages="$errors->get('amount')" />
    </div>

    <div class="grid gap-2">
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" x-model="category" x-ref="category" required class="input">
            <option value="">Pilih kategori</option>
            @foreach($categories->groupBy(fn ($category) => $category->type->label()) as $type => $typeCategories)
                <optgroup label="{{ $type }}">
                    @foreach($typeCategories as $category)
                        <option value="{{ $category->id }}" data-type="{{ $category->type->value }}" @selected($initialCategoryId == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="grid gap-2">
            <x-input-label for="occurred_at" value="Tanggal" />
            <x-text-input id="occurred_at" name="occurred_at" type="date" :value="old('occurred_at', isset($transaction) ? $transaction->occurred_at->format('Y-m-d') : now()->format('Y-m-d'))" required />
            <x-input-error :messages="$errors->get('occurred_at')" />
        </div>

        <div class="grid gap-2">
            <x-input-label for="note" value="Catatan (opsional)" />
            <textarea id="note" name="note" rows="2" maxlength="255" class="input" placeholder="contoh: servis motor">{{ old('note', $transaction->note ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('note')" />
        </div>
    </div>

    <input type="hidden" name="source" value="manual">

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-end">
        <a href="{{ route('transactions.index') }}" class="btn-secondary">Batal</a>
        <x-primary-button class="w-full sm:w-auto">{{ $isEdit ? 'Simpan perubahan' : 'Simpan catatan' }}</x-primary-button>
    </div>
</form>
