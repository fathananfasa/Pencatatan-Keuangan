@props(['month', 'options'])

<form method="GET" class="flex items-center gap-3">
    <label for="month" class="text-sm font-semibold text-ink-muted">Bulan</label>
    <div class="relative">
        <select id="month" name="month" onchange="this.form.submit()" class="input min-w-[11.5rem] appearance-none py-2.5 pl-10 pr-9 text-sm font-semibold">
            @foreach($options as $value => $label)
                <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
            @endforeach
        </select>
        <x-icon name="calendar" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-savings" />
        <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted" />
    </div>
</form>
