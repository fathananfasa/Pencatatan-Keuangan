<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-teal-600">Moneyflow</p><h2 class="text-2xl font-semibold text-slate-900">Bulan ini</h2></div>
            <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">Lihat semua transaksi →</a>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-8 sm:px-6 lg:px-8" x-data="voiceRecorder">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-emerald-50 p-5"><p class="text-sm text-emerald-700">Pemasukan</p><p class="mt-2 text-2xl font-bold text-emerald-800">Rp0</p></div>
            <div class="rounded-2xl bg-rose-50 p-5"><p class="text-sm text-rose-700">Pengeluaran</p><p class="mt-2 text-2xl font-bold text-rose-800">Rp0</p></div>
            <div class="rounded-2xl bg-slate-900 p-5 text-white"><p class="text-sm text-slate-300">Sisa</p><p class="mt-2 text-2xl font-bold">Rp0</p></div>
        </div>

        <section class="relative overflow-hidden rounded-3xl bg-teal-900 p-6 text-white shadow-xl sm:p-8">
            <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-700/50"></div>
            <div class="relative grid gap-6 sm:grid-cols-[1fr_auto] sm:items-center">
                <div><p class="text-sm font-medium uppercase tracking-[0.18em] text-teal-200">Catat seketika</p><h3 class="mt-2 text-2xl font-semibold">Ucapkan pengeluaranmu</h3><p class="mt-2 max-w-md text-sm leading-6 text-teal-100">Contoh: “Belanja bulanan lima ratus tujuh tiga tiga ratus lima lima”. Kami akan menyiapkan catatan untuk Anda periksa.</p></div>
                <button type="button" @click="start" :disabled="status === 'listening' || status === 'parsing'" class="grid h-24 w-24 place-items-center rounded-full bg-white text-teal-800 shadow-lg transition hover:scale-105 disabled:cursor-wait disabled:opacity-70"><span class="text-3xl" x-text="status === 'listening' ? '•••' : '🎙'" aria-hidden="true"></span><span class="sr-only">Mulai rekam suara</span></button>
            </div>
            <p x-show="status === 'listening'" class="relative mt-5 text-sm text-teal-100">Mendengarkan… silakan bicara.</p>
            <p x-show="status === 'parsing'" class="relative mt-5 text-sm text-teal-100">Membaca catatan…</p>
            <p x-show="error" x-text="error" class="relative mt-5 rounded-xl bg-rose-500/20 px-4 py-3 text-sm text-rose-100"></p>
            <p x-show="!supported" class="relative mt-5 rounded-xl bg-amber-400/20 px-4 py-3 text-sm text-amber-100">Browser ini belum mendukung input suara. Gunakan catatan manual.</p>
        </section>

        <section x-show="status === 'review'" x-cloak class="rounded-3xl border border-teal-100 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-start justify-between gap-4"><div><p class="text-sm font-medium uppercase tracking-[0.18em] text-teal-600">Periksa dulu</p><h3 class="mt-1 text-xl font-semibold text-slate-900">Sudah benar?</h3></div><span x-show="result?.unrecognized" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Perlu diperiksa</span></div>
            <blockquote class="mt-5 rounded-2xl bg-slate-50 p-4 text-sm italic text-slate-600" x-text="'“' + transcript + '”'"></blockquote>
            <form @submit.prevent="save" class="mt-6 grid gap-5">
                <div class="grid gap-2"><label for="voice_category" class="text-sm font-semibold text-slate-700">Kategori</label><select id="voice_category" x-model="form.category_id" required class="rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500"><option value="">Pilih kategori</option>@foreach(auth()->user()->categories()->active()->get()->groupBy(fn ($category) => $category->type->label()) as $type => $categories)<optgroup label="{{ $type }}">@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</optgroup>@endforeach</select></div>
                <div class="grid gap-2"><label for="voice_amount" class="text-sm font-semibold text-slate-700">Nominal</label><input id="voice_amount" type="number" min="1" max="1000000000000" x-model="form.amount" required class="rounded-xl border-slate-200 text-lg font-semibold focus:border-teal-500 focus:ring-teal-500"><p class="text-xs text-slate-500" x-text="form.amount ? 'Rp' + formattedAmount() : 'Nominal belum terbaca'" ></p></div>
                <div class="grid gap-2"><label for="voice_date" class="text-sm font-semibold text-slate-700">Tanggal</label><input id="voice_date" type="date" x-model="form.occurred_at" required class="rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500"></div>
                <div class="grid gap-2"><label for="voice_note" class="text-sm font-semibold text-slate-700">Catatan</label><input id="voice_note" type="text" maxlength="255" x-model="form.note" class="rounded-xl border-slate-200 focus:border-teal-500 focus:ring-teal-500"></div>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><button type="button" @click="cancel" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button><button type="submit" :disabled="status === 'saving'" class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800 disabled:opacity-60" x-text="status === 'saving' ? 'Menyimpan…' : 'Simpan catatan'"></button></div>
            </form>
        </section>

        <div class="flex items-center justify-center"><a href="{{ route('transactions.create') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm hover:border-teal-300 hover:text-teal-700">+ Catat manual</a></div>
    </div>
</x-app-layout>
