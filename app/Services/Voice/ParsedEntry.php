<?php

namespace App\Services\Voice;

use App\Enums\TransactionType;
use Carbon\CarbonImmutable;

readonly class ParsedEntry
{
    public function __construct(
        public TransactionType $type,
        public ?int $amount,
        public ?int $categoryId,
        public ?string $categoryName,
        public CarbonImmutable $occurredAt,
        public ?string $note,
        public float $confidence,
        public string $transcript,
    ) {}

    /**
     * @return array{type: string, amount: ?int, category_id: ?int, category_name: ?string, occurred_at: string, note: ?string, confidence: float, transcript: string, unrecognized: bool}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'amount' => $this->amount,
            'category_id' => $this->categoryId,
            'category_name' => $this->categoryName,
            'occurred_at' => $this->occurredAt->format('Y-m-d'),
            'note' => $this->note,
            'confidence' => $this->confidence,
            'transcript' => $this->transcript,
            'unrecognized' => $this->amount === null || $this->categoryId === null,
        ];
    }
}
