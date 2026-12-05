<?php

namespace App\Support;

final class Rupiah
{
    public static function format(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    public static function formatShort(int $amount): string
    {
        if ($amount < 1_000_000) {
            return number_format($amount / 1_000, 0, ',', '.').' rb';
        }

        return rtrim(rtrim(number_format($amount / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
    }
}
