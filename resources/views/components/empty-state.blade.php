@props(['title' => 'Belum ada data', 'description' => 'Belum ada catatan untuk ditampilkan.'])
<div {{ $attributes->merge(['class' => 'grid place-items-center gap-2 px-6 py-16 text-center']) }}>
    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-teal-50 text-xl text-teal-700">◌</div>
    <h3 class="text-lg font-semibold text-slate-800">{{ $title }}</h3>
    <p class="max-w-sm text-sm text-slate-500">{{ $description }}</p>
    @isset($action){{ $action }}@endisset
</div>
