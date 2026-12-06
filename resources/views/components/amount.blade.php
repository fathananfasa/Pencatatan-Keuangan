@props(['amount' => 0, 'type' => null, 'short' => false, 'signed' => false])

@php
    $formatted = $short ? \App\Support\Rupiah::formatShort((int) $amount) : \App\Support\Rupiah::format((int) $amount);
    $sign = $signed ? ($type === 'income' ? '+' : ($type === 'expense' ? '-' : '')) : '';
    $color = $type === 'income' ? 'text-income' : ($type === 'expense' ? 'text-expense' : 'text-ink');
@endphp

<span {{ $attributes->merge(['class' => 'amount whitespace-nowrap font-semibold ' . $color]) }}>{{ $sign }}{{ $formatted }}</span>
