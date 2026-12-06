@props(['label', 'amount', 'tone' => 'lavender', 'large' => false])

@php
    $tones = [
        'mint' => ['surface' => 'border-mint bg-mint/70', 'label' => 'text-income/85', 'value' => 'text-income'],
        'peach' => ['surface' => 'border-peach bg-peach/75', 'label' => 'text-expense/85', 'value' => 'text-expense'],
        'lavender' => ['surface' => 'border-lavender bg-lavender', 'label' => 'text-[#5F4D96]/75', 'value' => 'text-[#4D3D7D]'],
        'butter' => ['surface' => 'border-butter bg-butter/80', 'label' => 'text-[#8A6A1F]/80', 'value' => 'text-[#725616]'],
    ];

    $toneStyles = $tones[$tone] ?? $tones['lavender'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-[22px] border p-5 ' . $toneStyles['surface']]) }}>
    <p class="text-sm font-semibold {{ $toneStyles['label'] }}">{{ $label }}</p>
    <p class="amount mt-2 font-semibold {{ $large ? 'text-3xl xl:text-4xl' : 'text-2xl' }} {{ $toneStyles['value'] }}">{{ $amount }}</p>
</div>
