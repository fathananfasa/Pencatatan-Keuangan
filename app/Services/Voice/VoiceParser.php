<?php

namespace App\Services\Voice;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Support\Collection;

class VoiceParser
{
    public function __construct(private readonly AmountExtractor $amountExtractor = new AmountExtractor, private readonly DateExtractor $dateExtractor = new DateExtractor) {}

    /**
     * @param  Collection<int, Category>  $categories
     */
    public function parse(string $transcript, Collection $categories): ParsedEntry
    {
        $original = trim($transcript);
        $normalized = mb_strtolower($original);
        $amountResult = $this->amountExtractor->extract($normalized);
        $dateResult = $this->dateExtractor->extract($amountResult['cleaned']);
        $type = $this->detectType($dateResult['cleaned'], $categories);
        [$category, $confidence, $matchedKeyword] = $this->matchCategory($dateResult['cleaned'], $categories, $type);
        $note = $this->buildNote($dateResult['cleaned'], $category, $matchedKeyword);

        return new ParsedEntry(
            type: $type,
            amount: $amountResult['amount'],
            categoryId: $category?->id,
            categoryName: $category?->name,
            occurredAt: $dateResult['date'],
            note: $note,
            confidence: $confidence,
            transcript: $original,
        );
    }

    /**
     * @param  Collection<int, Category>  $categories
     */
    private function detectType(string $text, Collection $categories): TransactionType
    {
        $incomeMarkers = ['masuk', 'terima', 'diterima', 'dapat', 'gaji', 'gajian', 'bonus', 'jual', 'jualan', 'omzet', 'refund', 'kiriman', 'transferan', 'cair'];

        if (collect($incomeMarkers)->contains(fn (string $marker): bool => preg_match('/\b'.preg_quote($marker, '/').'\b/u', $text) === 1)) {
            return TransactionType::Income;
        }

        return $categories->contains(fn (Category $category): bool => $category->type === TransactionType::Income && $this->keywordMatch($text, $category->keywords ?? [])
        ) ? TransactionType::Income : TransactionType::Expense;
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @return array{0: ?Category, 1: float, 2: ?string}
     */
    private function matchCategory(string $text, Collection $categories, TransactionType $type): array
    {
        $best = null;
        $bestScore = 0;
        $bestKeyword = null;

        foreach ($categories->where('type', $type) as $category) {
            if ($category->is_fallback) {
                continue;
            }

            foreach ($category->keywords ?? [] as $keyword) {
                if (! $this->keywordMatch($text, [$keyword])) {
                    continue;
                }

                $tokens = count(preg_split('/\s+/u', trim($keyword), -1, PREG_SPLIT_NO_EMPTY));
                $score = mb_strlen($keyword) * 2 + $tokens;
                if ($score > $bestScore) {
                    $best = $category;
                    $bestScore = $score;
                    $bestKeyword = $keyword;
                }
            }
        }

        $fallback = $categories->first(fn (Category $category): bool => $category->type === $type && $category->is_fallback);
        $category = $best ?? $fallback;
        $confidence = $best === null || $bestKeyword === null ? 0.0 : min(1.0, $bestScore / (mb_strlen($bestKeyword) * 2));

        return [$category, $confidence, $bestKeyword];
    }

    /** @param  array<int, string>  $keywords */
    private function keywordMatch(string $text, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (preg_match('/(?<![\pL\pN])'.preg_quote($keyword, '/').'(?!(?:[\pL\pN]))/iu', $text) === 1) {
                return true;
            }
        }

        return false;
    }

    private function buildNote(string $text, ?Category $category, ?string $keyword): ?string
    {
        if ($category?->is_fallback) {
            return null;
        }

        $keywords = $category?->keywords ?? [];
        usort($keywords, fn (string $left, string $right): int => mb_strlen($right) <=> mb_strlen($left));
        foreach ($keywords as $categoryKeyword) {
            $text = preg_replace('/(?<![\pL\pN])'.preg_quote($categoryKeyword, '/').'(?!(?:[\pL\pN]))/iu', '', $text) ?? $text;
        }
        foreach (['masuk', 'terima', 'diterima', 'dapat', 'gaji', 'gajian', 'bonus', 'jual', 'jualan', 'omzet', 'refund', 'kiriman', 'transferan', 'cair', 'beli', 'sesuatu'] as $marker) {
            $text = preg_replace('/(?<![\pL\pN])'.preg_quote($marker, '/').'(?!(?:[\pL\pN]))/iu', '', $text) ?? $text;
        }
        if ($keyword !== null) {
            $text = preg_replace('/(?<![\pL\pN])'.preg_quote($keyword, '/').'(?!(?:[\pL\pN]))/iu', '', $text) ?? $text;
        }

        $note = trim((string) preg_replace('/\s+/u', ' ', $text));

        return $note === '' ? null : mb_substr($note, 0, 255);
    }
}
