@props(['eyebrow' => 'Moneyflow', 'title'])

<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 class="mt-1.5 font-display text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>
        @isset($description)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-ink-muted">{{ $description }}</p>
        @endisset
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
    @endisset
</div>
