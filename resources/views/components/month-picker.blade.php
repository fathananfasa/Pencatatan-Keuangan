@props(['month', 'options'])
<form method="GET" class="flex items-center gap-3">
    <label for="month" class="text-sm font-medium text-slate-600">Bulan</label>
    <select id="month" name="month" onchange="this.form.submit()" class="rounded-xl border-slate-200 bg-white text-sm focus:border-teal-500 focus:ring-teal-500">
        @foreach($options as $value => $label)
            <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
        @endforeach
    </select>
</form>
