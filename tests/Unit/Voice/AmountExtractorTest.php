<?php

namespace Tests\Unit\Voice;

use App\Services\Voice\AmountExtractor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AmountExtractorTest extends TestCase
{
    #[DataProvider('spokenAmounts')]
    public function test_it_extracts_the_amount_from_spoken_text(
        string $input,
        ?int $expectedAmount,
        string $expectedCleaned,
    ): void {
        $result = (new AmountExtractor)->extract($input);

        $this->assertSame($expectedAmount, $result['amount']);
        $this->assertSame($expectedCleaned, $result['cleaned']);
    }

    /**
     * @return array<string, array{string, ?int, string}>
     */
    public static function spokenAmounts(): array
    {
        return [
            'spoken digits without multiplier' => ['lima ratus tujuh tiga tiga ratus lima lima', 573355, ''],
            'spoken digits after other words' => ['belanja bulanan lima ratus tujuh tiga tiga ratus lima lima', 573355, 'belanja bulanan'],
            'digits with ribu suffix' => ['makan siang 25 ribu', 25000, 'makan siang'],
            'spoken tens with ribu suffix' => ['makan siang dua puluh lima ribu', 25000, 'makan siang'],
            'hundreds of thousands' => ['lima ratus ribu', 500000, ''],
            'millions and thousands' => ['satu juta dua ratus lima puluh ribu', 1250000, ''],
            'teen thousands and hundreds' => ['dua belas ribu lima ratus', 12500, ''],
            'one hundred fifty thousand' => ['seratus lima puluh ribu', 150000, ''],
            'one hundred' => ['seratus', 100, ''],
            'twelve' => ['dua belas', 12, ''],
            'plain digits' => ['573355', 573355, ''],
            'dot thousand separators' => ['573.355', 573355, ''],
            'rupiah prefix separated by space' => ['Rp 573.355', 573355, ''],
            'rupiah prefix attached to amount' => ['beli kopi Rp25.000', 25000, 'beli kopi'],
            'decimal millions' => ['1,5 juta', 1500000, ''],
            'attached ribu suffix' => ['25rb', 25000, ''],
            'multiplier wins over earlier number' => ['beli 2 kopi 25 ribu', 25000, 'beli 2 kopi'],
            'text without any number' => ['tanpa angka sama sekali', null, 'tanpa angka sama sekali'],
            'empty text' => ['', null, ''],
        ];
    }

    #[DataProvider('matchedSnippets')]
    public function test_it_reports_the_matched_snippet_from_the_original_text(string $input, ?string $expectedMatched): void
    {
        $this->assertSame($expectedMatched, (new AmountExtractor)->extract($input)['matched']);
    }

    /**
     * @return array<string, array{string, ?string}>
     */
    public static function matchedSnippets(): array
    {
        return [
            'spoken phrase' => ['makan siang dua puluh lima ribu', 'dua puluh lima ribu'],
            'attached rupiah prefix' => ['beli kopi Rp25.000', 'Rp25.000'],
            'separated rupiah prefix' => ['Rp 573.355', 'Rp 573.355'],
            'no amount' => ['tanpa angka sama sekali', null],
        ];
    }
}
