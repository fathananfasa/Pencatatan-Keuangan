@props(['title' => 'Belum ada data', 'description' => 'Belum ada catatan untuk ditampilkan.'])

<div {{ $attributes->merge(['class' => 'grid place-items-center gap-3 px-6 py-14 text-center']) }}>
    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-savings">
        <x-icon name="inbox" class="h-6 w-6" />
    </div>
    <h3 class="font-display text-lg font-semibold text-ink">{{ $title }}</h3>
    <p class="max-w-sm text-sm leading-6 text-ink-muted">{{ $description }}</p>
    @isset($action){{ $action }}@endisset
</div>
