<x-app-layout>
    <x-slot name="header">
        <x-page-header eyebrow="Moneyflow" title="Kelola kategori">
            <x-slot:actions>
                <a href="{{ route('dashboard') }}" class="btn-quiet">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Dashboard
                </a>
            </x-slot:actions>
        </x-page-header>
    </x-slot>

    <div class="mx-auto grid max-w-4xl gap-6">
        @if(session('status'))
            <div class="flex items-center gap-2 rounded-[14px] border border-mint bg-mint/60 px-4 py-3 text-sm font-semibold text-income" role="status">
                <x-icon name="check" class="h-4 w-4 shrink-0" />
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-start gap-2 rounded-[14px] border border-expense/30 bg-peach px-4 py-3 text-sm font-semibold text-expense" role="alert">
                <x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <section class="card p-6 sm:p-8" aria-labelledby="add-category-heading">
            <h2 id="add-category-heading" class="font-display text-lg font-semibold text-ink">Tambah kategori</h2>
            <p class="mt-1 text-sm leading-6 text-ink-muted">Kategori baru langsung tersedia untuk catatan manual dan pencocokan suara.</p>

            <form method="POST" action="{{ route('categories.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                @csrf

                <div class="grid gap-2">
                    <label for="name" class="field-label">Nama</label>
                    <input id="name" name="name" value="{{ old('name') }}" required maxlength="50" class="input">
                </div>

                <div class="grid gap-2">
                    <label for="type" class="field-label">Jenis</label>
                    <select id="type" name="type" required class="input">
                        <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
                        <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                    </select>
                </div>

                <div class="grid gap-2 sm:col-span-2">
                    <label for="keywords" class="field-label">Sinonim <span class="font-normal text-ink-muted">(opsional)</span></label>
                    <input id="keywords" name="keywords" value="{{ old('keywords') }}" placeholder="contoh: kucing, vet, hewan" class="input">
                    <p class="field-help">Pisahkan dengan koma agar voice parser lebih mudah mengenali kategori.</p>
                </div>

                <div class="flex justify-end sm:col-span-2">
                    <button class="btn-primary w-full sm:w-auto">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah kategori
                    </button>
                </div>
            </form>
        </section>

        @foreach(['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $label)
            <section class="card overflow-hidden" aria-labelledby="category-{{ $type }}-heading">
                <div class="flex items-center justify-between gap-4 border-b border-line px-6 py-5">
                    <h2 id="category-{{ $type }}-heading" class="font-display text-lg font-semibold text-ink">{{ $label }}</h2>
                    <span class="pill {{ $type === 'expense' ? 'bg-peach text-expense' : 'bg-mint text-income' }}">{{ $categories->where('type.value', $type)->count() }} kategori</span>
                </div>

                <div class="grid">
                    @forelse($categories->where('type.value', $type) as $category)
                        <div class="flex flex-col gap-4 border-b border-line px-6 py-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h3 class="font-semibold text-ink">{{ $category->name }}</h3>
                                    <span class="pill {{ $category->is_active ? 'pill-active' : 'pill-inactive' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </div>
                                <p class="mt-1.5 text-sm leading-6 text-ink-muted">
                                    {{ $category->transactions_count }} transaksi
                                    @if($category->keywords)
                                        · {{ implode(', ', $category->keywords) }}
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('categories.update', $category) }}" @if($category->is_active) onsubmit="return confirm('Nonaktifkan kategori ini? Transaksi lama tetap tersimpan.')" @endif>
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="name" value="{{ $category->name }}">
                                    <input type="hidden" name="type" value="{{ $category->type->value }}">
                                    <input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}">
                                    <input type="hidden" name="keywords" value="{{ implode(', ', $category->keywords ?? []) }}">
                                    <button class="btn-secondary min-h-9 px-3 py-1.5">{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>

                                @if($category->transactions_count === 0)
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger min-h-9 px-3 py-1.5">
                                            <x-icon name="trash" class="h-4 w-4" />
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada kategori custom" description="Kategori bawaan sudah tersedia. Tambahkan kategori baru bila perlu." />
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
