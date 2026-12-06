<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\Voice\VoiceParser;
use App\Support\CategoryPreset;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VoiceParserTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Collection $categories;

    private VoiceParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-05 09:00', 'Asia/Jakarta'));
        $this->user = User::factory()->create();
        CategoryPreset::seedFor($this->user);
        $this->categories = $this->user->categories()->active()->get();
        $this->parser = new VoiceParser;
    }

    #[DataProvider('transactions')]
    public function test_it_parses_spoken_transactions(string $text, string $type, string $category, int $amount, ?string $note): void
    {
        $entry = $this->parser->parse($text, $this->categories);
        $this->assertSame($type, $entry->type->value);
        $this->assertSame($category, $entry->categoryName);
        $this->assertSame($amount, $entry->amount);
        $this->assertSame($note, $entry->note);
    }

    /** @return array<string, array{string, string, string, int, ?string}> */
    public static function transactions(): array
    {
        return [
            'belanja' => ['belanja bulanan lima ratus tujuh tiga tiga ratus lima lima', 'expense', 'Belanja Bulanan', 573355, null],
            'makan' => ['makan siang 25 ribu', 'expense', 'Makan & Minum', 25000, null],
            'jajan' => ['jajan 10 ribu', 'expense', 'Makan & Minum', 10000, null],
            'obat' => ['obat apotek 45 ribu kemarin', 'expense', 'Kesehatan', 45000, null],
            'note' => ['makan 25 ribu pagi tadi', 'expense', 'Makan & Minum', 25000, 'pagi'],
            'gaji' => ['gaji 5 juta', 'income', 'Gaji', 5000000, null],
            'transfer' => ['dapat transferan 200rb', 'income', 'Transfer Masuk', 200000, null],
            'asr written millions with speech group' => ['gaji masuk 10.435 536', 'income', 'Gaji', 10435536, null],
            'income fallback' => ['dapat uang belanja 500rb', 'income', 'Lain Masuk', 500000, null],
            'expense fallback' => ['beli sesuatu 10 ribu', 'expense', 'Lain-lain', 10000, null],
        ];
    }

    public function test_unrecognized_amount_is_safe_to_confirm(): void
    {
        $entry = $this->parser->parse('belanja bulanan tadi', $this->categories);
        $this->assertNull($entry->amount);
        $this->assertNotNull($entry->categoryId);
        $this->assertTrue($entry->toArray()['unrecognized']);
    }

    public function test_empty_transcript_is_unrecognized(): void
    {
        $entry = $this->parser->parse('', $this->categories);
        $this->assertNull($entry->amount);
        $this->assertTrue($entry->toArray()['unrecognized']);
    }
}
