<?php

namespace App\Services\Voice;

class AmountExtractor
{
    private const MAX_AMOUNT = 1_000_000_000_000;

    private const DIGIT_WORDS = [
        'nol' => 0,
        'satu' => 1,
        'dua' => 2,
        'tiga' => 3,
        'empat' => 4,
        'lima' => 5,
        'enam' => 6,
        'tujuh' => 7,
        'delapan' => 8,
        'sembilan' => 9,
    ];

    private const MULTIPLIER_WORDS = [
        'rb' => 1_000,
        'ribu' => 1_000,
        'seribu' => 1_000,
        'jt' => 1_000_000,
        'juta' => 1_000_000,
        'sejuta' => 1_000_000,
    ];

    private const CURRENCY_WORDS = ['rp', 'rupiah', 'perak'];

    /**
     * Extract the amount from an Indonesian spoken transaction text.
     *
     * @return array{amount: ?int, cleaned: string, matched: ?string}
     */
    public function extract(string $text): array
    {
        [$normalized, $map] = $this->normalize($text);

        $candidates = [];

        foreach ($this->spans($this->tokenize($normalized)) as $span) {
            $value = $this->parseSpan($span);

            if ($value === null || $value <= 0 || $value > self::MAX_AMOUNT) {
                continue;
            }

            $candidates[] = [
                'amount' => (int) round($value),
                'start' => $span[0]['start'],
                'end' => $span[count($span) - 1]['end'],
                'boosted' => $this->isBoosted($span),
            ];
        }

        if ($candidates === []) {
            return ['amount' => null, 'cleaned' => $this->tidy($text), 'matched' => null];
        }

        $pool = array_values(array_filter($candidates, fn (array $candidate): bool => $candidate['boosted']));

        if ($pool === []) {
            $pool = $candidates;
        }

        $best = $pool[0];

        foreach ($pool as $candidate) {
            if ($candidate['amount'] >= $best['amount']) {
                $best = $candidate;
            }
        }

        $start = $map[$best['start']];
        $end = $map[$best['end'] - 1] + 1;

        return [
            'amount' => $best['amount'],
            'cleaned' => $this->tidy(mb_substr($text, 0, $start).' '.mb_substr($text, $end)),
            'matched' => trim(mb_substr($text, $start, $end - $start)),
        ];
    }

    /**
     * Lowercase the text, replace everything except letters, digits, dots, commas
     * and spaces with a space, collapse whitespace, and keep a map from every
     * normalized character back to its position in the original string.
     *
     * @return array{0: string, 1: list<int>}
     */
    private function normalize(string $text): array
    {
        $characters = mb_str_split($text);
        $normalized = [];
        $map = [];
        $previousWasSpace = true;

        foreach ($characters as $index => $character) {
            $lower = mb_strtolower($character);

            if ($lower === '') {
                continue;
            }

            if (preg_match('/^[\p{L}\p{N}.,]$/u', $lower) !== 1) {
                if ($previousWasSpace) {
                    continue;
                }

                $normalized[] = ' ';
                $map[] = $index;
                $previousWasSpace = true;

                continue;
            }

            foreach (mb_str_split($lower) as $part) {
                $normalized[] = $part;
                $map[] = $index;
            }

            $previousWasSpace = false;
        }

        if ($normalized !== [] && end($normalized) === ' ') {
            array_pop($normalized);
            array_pop($map);
        }

        return [implode('', $normalized), $map];
    }

    /**
     * @return list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>
     */
    private function tokenize(string $normalized): array
    {
        $characters = mb_str_split($normalized);
        $raw = [];
        $length = count($characters);
        $position = 0;

        while ($position < $length) {
            if ($characters[$position] === ' ') {
                $position++;

                continue;
            }

            $start = $position;

            while ($position < $length && $characters[$position] !== ' ') {
                $position++;
            }

            $raw[] = [
                'text' => implode('', array_slice($characters, $start, $position - $start)),
                'start' => $start,
                'end' => $position,
            ];
        }

        $tokens = [];
        $count = count($raw);

        for ($index = 0; $index < $count; $index++) {
            $token = $raw[$index];
            $text = $token['text'];

            if ($text === 'sebelas') {
                $tokens[] = $this->makeToken($token, 'number', 11.0);

                continue;
            }

            if ($text !== 'nol' && isset(self::DIGIT_WORDS[$text]) && ($raw[$index + 1]['text'] ?? null) === 'belas') {
                $value = 10 + self::DIGIT_WORDS[$text];
                $merged = ['text' => (string) $value, 'start' => $token['start'], 'end' => $raw[$index + 1]['end']];

                $tokens[] = $this->makeToken($merged, 'number', (float) $value);
                $index++;

                continue;
            }

            $numeric = $this->parseNumericToken($text);

            if ($numeric !== null) {
                $tokens[] = $this->makeToken($token, 'number', $numeric['value'], $numeric['boost']);

                continue;
            }

            if (isset(self::MULTIPLIER_WORDS[$text])) {
                $tokens[] = $this->makeToken($token, 'multiplier', (float) self::MULTIPLIER_WORDS[$text], true);

                continue;
            }

            if (in_array($text, self::CURRENCY_WORDS, true) || preg_match('/^rp\.*$/', $text) === 1) {
                $tokens[] = $this->makeToken($token, 'currency', null, true);

                continue;
            }

            if (isset(self::DIGIT_WORDS[$text])) {
                $tokens[] = $this->makeToken($token, 'word', (float) self::DIGIT_WORDS[$text]);

                continue;
            }

            if ($text === 'seratus') {
                $tokens[] = $this->makeToken($token, 'word', 100.0);

                continue;
            }

            if ($text === 'sepuluh') {
                $tokens[] = $this->makeToken($token, 'word', 10.0);

                continue;
            }

            if ($text === 'puluh' || $text === 'ratus') {
                $tokens[] = $this->makeToken($token, 'word', null);

                continue;
            }

            $tokens[] = $this->makeToken($token, 'other', null);
        }

        return $tokens;
    }

    /**
     * @param  array{text: string, start: int, end: int}  $token
     * @return array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}
     */
    private function makeToken(array $token, string $kind, ?float $value, bool $boost = false): array
    {
        return [
            'text' => $token['text'],
            'start' => $token['start'],
            'end' => $token['end'],
            'kind' => $kind,
            'value' => $value,
            'boost' => $boost,
        ];
    }

    /**
     * Parse a written number such as "573.355", "25rb" or "Rp25.000".
     *
     * @return array{value: float, boost: bool}|null
     */
    private function parseNumericToken(string $text): ?array
    {
        $rest = $text;
        $boost = false;

        if (str_starts_with($rest, 'rp') && preg_match('/^\d/', substr($rest, 2)) === 1) {
            $rest = substr($rest, 2);
            $boost = true;
        }

        $rest = rtrim($rest, '.,');

        if (preg_match('/^(\d{1,3}(?:[.,]\d{3})+|\d+(?:[.,]\d+)?)(rb|ribu|jt|juta|rupiah|perak)?$/', $rest, $matches) !== 1) {
            return null;
        }

        $number = $matches[1];
        $suffix = $matches[2] ?? '';

        if (preg_match('/^\d{1,3}(?:[.,]\d{3})+$/', $number) === 1) {
            $value = (float) preg_replace('/[.,]/', '', $number);
        } else {
            $value = (float) str_replace(',', '.', $number);
        }

        $multiplier = match ($suffix) {
            'rb', 'ribu' => 1_000.0,
            'jt', 'juta' => 1_000_000.0,
            default => 1.0,
        };

        if ($suffix !== '') {
            $boost = true;
        }

        return ['value' => $value * $multiplier, 'boost' => $boost];
    }

    /**
     * Group consecutive number-like tokens into candidate spans. A span is closed
     * as soon as a bare number follows a group that already carries a multiplier
     * or a currency marker, so "25 ribu 2 orang" keeps the quantity out of the
     * amount instead of summing both into 25.002.
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $tokens
     * @return list<list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>>
     */
    private function spans(array $tokens): array
    {
        $spans = [];
        $current = [];
        $count = count($tokens);

        for ($index = 0; $index < $count; $index++) {
            $token = $tokens[$index];
            $next = $tokens[$index + 1] ?? null;

            if (! in_array($token['kind'], ['number', 'word', 'multiplier', 'currency'], true)) {
                if ($current !== []) {
                    $spans[] = $current;
                    $current = [];
                }

                continue;
            }

            if ($current !== [] && $this->startsNewSpan($current, $token, $next)) {
                $spans[] = $current;
                $current = [];
            }

            $current[] = $token;
        }

        if ($current !== []) {
            $spans[] = $current;
        }

        return array_values(array_filter($spans, function (array $span): bool {
            foreach ($span as $token) {
                if (in_array($token['kind'], ['number', 'word', 'multiplier'], true)) {
                    return true;
                }
            }

            return false;
        }));
    }

    /**
     * Decide whether a number-like token starts a new candidate instead of
     * continuing the current one.
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $current
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $token
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}|null  $next
     */
    private function startsNewSpan(array $current, array $token, ?array $next): bool
    {
        $last = $current[count($current) - 1];

        if ($last['kind'] === 'number' && $token['kind'] === 'number') {
            if ($this->isThousandGroupPair($last, $token)) {
                return false;
            }

            return $this->isBareNumber($token, $next);
        }

        return $this->hasMarker($current) && $this->isBareNumber($token, $next);
    }

    /**
     * Speech recognition often returns thousands as space-separated groups,
     * such as "573 355" for 573.355. Join those groups instead of treating
     * each one as a separate candidate.
     *
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $last
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $token
     */
    private function isThousandGroupPair(array $last, array $token): bool
    {
        return ($this->isPlainDigitGroup($last) || $this->isFormattedThousandsGroup($last))
            && $this->isPlainDigitGroup($token)
            && mb_strlen($token['text']) === 3;
    }

    /**
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $token
     */
    private function isPlainDigitGroup(array $token): bool
    {
        return $token['kind'] === 'number'
            && $token['boost'] === false
            && preg_match('/^\d{1,3}$/', $token['text']) === 1;
    }

    /**
     * A written thousand such as "10.435" or "1,250,000".
     *
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $token
     */
    private function isFormattedThousandsGroup(array $token): bool
    {
        return $token['kind'] === 'number'
            && $token['boost'] === false
            && preg_match('/^\d{1,3}(?:[.,]\d{3})+$/', $token['text']) === 1;
    }

    /**
     * Concatenate space-separated digit groups ("573 355" -> 573355) when the
     * span is a pure thousands grouping. Returns null when the span does not
     * follow that shape, so other number handling stays in charge.
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function groupedDigitValue(array $span): ?float
    {
        $groups = array_values(array_filter($span, fn (array $token): bool => $token['kind'] !== 'currency'));

        if (count($groups) < 2) {
            return null;
        }

        $first = $groups[0];

        if (! $this->isPlainDigitGroup($first) && ! $this->isFormattedThousandsGroup($first)) {
            return null;
        }

        foreach ($groups as $index => $group) {
            if ($index === 0) {
                continue;
            }

            if (! $this->isPlainDigitGroup($group) || mb_strlen($group['text']) !== 3) {
                return null;
            }
        }

        $digits = implode('', array_map(fn (array $group): string => (string) preg_replace('/[.,]/', '', $group['text']), $groups));

        return (float) $digits;
    }

    /**
     * A span has a marker when it already holds a number and at least one
     * multiplier or currency token.
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function hasMarker(array $span): bool
    {
        $hasNumber = false;
        $hasMarker = false;

        foreach ($span as $token) {
            if (in_array($token['kind'], ['number', 'word'], true)) {
                $hasNumber = true;
            }

            if ($token['kind'] === 'multiplier' || $token['kind'] === 'currency' || ($token['kind'] === 'number' && $token['boost'])) {
                $hasMarker = true;
            }
        }

        return $hasNumber && $hasMarker;
    }

    /**
     * A bare number is one that does not form a scale group with the token that
     * follows it. "lima ratus", "dua ribu", "dua rupiah" and "500rb" continue a
     * number, so composite dictation such as "1jt 500rb" stays a single amount,
     * while a quantity after it ("25 ribu 2 orang") does not.
     *
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}  $token
     * @param  array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}|null  $next
     */
    private function isBareNumber(array $token, ?array $next): bool
    {
        if ($token['kind'] === 'number') {
            if ($token['boost']) {
                return false;
            }

            return $next === null
                || ($next['kind'] !== 'multiplier'
                    && ! in_array($next['text'], ['puluh', 'ratus'], true));
        }

        if ($token['kind'] !== 'word' || ! isset(self::DIGIT_WORDS[$token['text']])) {
            return false;
        }

        if ($next === null) {
            return true;
        }

        return ! in_array($next['text'], ['puluh', 'ratus'], true)
            && $next['kind'] !== 'multiplier'
            && $next['kind'] !== 'currency';
    }

    /**
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function isBoosted(array $span): bool
    {
        foreach ($span as $token) {
            if ($token['boost']) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function parseSpan(array $span): ?float
    {
        $hasNumber = false;
        $hasWord = false;
        $hasMultiplier = false;

        foreach ($span as $token) {
            if (in_array($token['kind'], ['number', 'word'], true)) {
                $hasNumber = true;
            }

            if ($token['kind'] === 'word') {
                $hasWord = true;
            }

            if ($token['kind'] === 'multiplier' || ($token['kind'] === 'number' && $token['boost'])) {
                $hasMultiplier = true;
            }

            if ($token['kind'] === 'multiplier' && in_array($token['text'], ['seribu', 'sejuta'], true)) {
                $hasNumber = true;
            }
        }

        if (! $hasNumber) {
            return null;
        }

        if ($hasMultiplier) {
            return $this->parseGroups($span);
        }

        if (! $hasWord) {
            $grouped = $this->groupedDigitValue($span);

            if ($grouped !== null) {
                return $grouped;
            }

            $total = 0.0;

            foreach ($span as $token) {
                if ($token['kind'] === 'number') {
                    $total += (float) $token['value'];
                }
            }

            return $total;
        }

        return $this->parseSpokenDigits($span);
    }

    /**
     * Parse a span that contains a multiplier (ribu/juta): every multiplier closes
     * the current group, which is then multiplied and added to the total.
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function parseGroups(array $span): float
    {
        $total = 0.0;
        $group = 0.0;
        $count = count($span);

        for ($index = 0; $index < $count; $index++) {
            $token = $span[$index];

            if ($token['kind'] === 'multiplier') {
                $total += ($group == 0.0 ? 1.0 : $group) * (float) $token['value'];
                $group = 0.0;

                continue;
            }

            $isDigit = $token['kind'] === 'number'
                || ($token['kind'] === 'word' && isset(self::DIGIT_WORDS[$token['text']]));

            if ($isDigit) {
                $value = (float) $token['value'];
                $next = $span[$index + 1] ?? null;

                if ($next !== null && $next['kind'] === 'word' && $next['text'] === 'puluh') {
                    $value *= 10;
                    $index++;
                } elseif ($next !== null && $next['kind'] === 'word' && $next['text'] === 'ratus') {
                    $value *= 100;
                    $index++;
                }

                $group += $value;

                continue;
            }

            if ($token['kind'] !== 'word') {
                continue;
            }

            $group += match ($token['text']) {
                'seratus' => 100.0,
                'sepuluh' => 10.0,
                'puluh' => 10.0,
                'ratus' => 100.0,
                default => (float) ($token['value'] ?? 0.0),
            };
        }

        return $total + $group;
    }

    /**
     * Parse a span without any multiplier by concatenating the spoken digits,
     * dropping the "puluh"/"ratus" words ("lima ratus tujuh tiga" -> "573").
     *
     * @param  list<array{text: string, start: int, end: int, kind: string, value: ?float, boost: bool}>  $span
     */
    private function parseSpokenDigits(array $span): ?float
    {
        $words = array_values(array_filter($span, fn (array $token): bool => $token['kind'] !== 'currency'));

        if (count($words) === 1 && $words[0]['kind'] === 'word' && $words[0]['text'] === 'seratus') {
            return 100.0;
        }

        $digits = '';

        foreach ($words as $token) {
            if ($token['kind'] === 'number') {
                $value = (float) $token['value'];

                if (! is_finite($value) || $value > self::MAX_AMOUNT) {
                    return null;
                }

                $digits .= (string) (int) round($value);

                continue;
            }

            if ($token['kind'] !== 'word') {
                continue;
            }

            $digits .= match ($token['text']) {
                'seratus' => '1',
                'sepuluh' => '10',
                'puluh', 'ratus' => '',
                default => (string) (int) $token['value'],
            };
        }

        return $digits === '' ? null : (float) $digits;
    }

    private function tidy(string $text): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return preg_match('/[\p{L}\p{N}]/u', $text) === 1 ? $text : '';
    }
}
