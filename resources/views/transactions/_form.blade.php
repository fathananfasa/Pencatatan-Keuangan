@php($isEdit = isset($transaction))
<form method="POST" action="{{ $isEdit ? route('transactions.update', $transaction) : route('transactions.store') }}" x-data="{ amount: '{{ old('amount', $transaction->amount ?? '') }}' }" class="grid gap-6">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-2">
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" required class="block w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            <option value="">Pilih kategori</option>
            @foreach($categories->groupBy(fn ($category) => $category->type->label()) as $type => $typeCategories)
                <optgroup label="{{ $type }}">
                    @foreach($typeCategories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" />
    </div>

    <div class="grid gap-2">
        <x-input-label for="amount_display" value="Nominal" />
        <input id="amount_display" type="text" inputmode="numeric" x-model="amount" @input="amount = amount.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')" placeholder="573.355" required class="block w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-lg font-semibold text-slate-800 shadow-sm focus:border-teal-500 focus:ring-teal-500">
        <input type="hidden" name="amount" :value="amount.replace(/\./g, '')">
        <x-input-error :messages="$errors->get('amount')" />
    </div>

    <div class="grid gap-2">
        <x-input-label for="occurred_at" value="Tanggal" />
        <x-text-input id="occurred_at" name="occurred_at" type="date" :value="old('occurred_at', isset($transaction) ? $transaction->occurred_at->format('Y-m-d') : now()->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('occurred_at')" />
    </div>

    <div class="grid gap-2">
        <x-input-label for="note" value="Catatan (opsional)" />
        <textarea id="note" name="note" rows="3" maxlength="255" class="block w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('note', $transaction->note ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('note')" />
    </div>

    <input type="hidden" name="source" value="manual">
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('transactions.index') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</a>
        <x-primary-button>{{ $isEdit ? 'Simpan perubahan' : 'Simpan catatan' }}</x-primary-button>
    </div>
</form>
