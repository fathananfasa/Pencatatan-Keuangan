<?php

namespace App\Services\Voice;

use Carbon\CarbonImmutable;

class DateExtractor
{
    /**
     * @return array{date: CarbonImmutable, cleaned: string}
     */
    public function extract(string $text): array
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $date = $today;
        $cleaned = mb_strtolower(trim($text));

        if (preg_match('/\bkemarin\s+lusa\b/u', $cleaned)) {
            $date = $today->subDays(2);
            $cleaned = preg_replace('/\bkemarin\s+lusa\b/u', '', $cleaned) ?? $cleaned;
        } elseif (preg_match('/\bkemarin\b|\bkemaren\b/u', $cleaned)) {
            $date = $today->subDay();
            $cleaned = preg_replace('/\bkemarin\b|\bkemaren\b/u', '', $cleaned) ?? $cleaned;
        } elseif (preg_match('/\b(?:tanggal|tgl)\s+(\d{1,2})\b/u', $cleaned, $matches)) {
            $day = max(1, min((int) $matches[1], $today->daysInMonth));
            $date = $today->setDay($day);
            $cleaned = preg_replace('/\b(?:tanggal|tgl)\s+\d{1,2}\b/u', '', $cleaned) ?? $cleaned;
        } else {
            $cleaned = preg_replace('/\b(?:hari ini|tadi|barusan)\b/u', '', $cleaned) ?? $cleaned;
        }

        return ['date' => $date, 'cleaned' => trim((string) preg_replace('/\s+/u', ' ', $cleaned))];
    }
}
