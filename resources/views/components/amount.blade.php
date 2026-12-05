@props(['amount' => 0, 'type' => null, 'short' => false])
@php($formatted = $short ? \App\Support\Rupiah::formatShort((int) $amount) : \App\Support\Rupiah::format((int) $amount))
<span {{ $attributes->merge(['class' => $type === 'income' ? 'text-emerald-700' : ($type === 'expense' ? 'text-rose-700' : 'text-slate-900')]) }}>{{ $formatted }}</span>
