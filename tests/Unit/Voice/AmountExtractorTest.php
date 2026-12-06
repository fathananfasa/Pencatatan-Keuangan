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
            'space separated thousands from speech recognition' => ['573 355', 573355, ''],
            'space separated thousands with rupiah prefix' => ['Rp 573 355', 573355, ''],
            'space separated millions from speech recognition' => ['1 250 000', 1250000, ''],
            'written thousands followed by speech group' => ['10.435 536', 10435536, ''],
            'written thousands with surrounding words' => ['gaji masuk 10.435 536', 10435536, 'gaji masuk'],
            'dot thousand separators' => ['573.355', 573355, ''],
            'rupiah prefix separated by space' => ['Rp 573.355', 573355, ''],
            'rupiah prefix attached to amount' => ['beli kopi Rp25.000', 25000, 'beli kopi'],
            'decimal millions' => ['1,5 juta', 1500000, ''],
            'attached ribu suffix' => ['25rb', 25000, ''],
            'multiplier wins over earlier number' => ['beli 2 kopi 25 ribu', 25000, 'beli 2 kopi'],
            'quantity after amount is not swallowed' => ['makan 25 ribu 2 orang', 25000, 'makan 2 orang'],
            'quantity after written currency is not swallowed' => ['bayar 25.000 rupiah 2 gelas', 25000, 'bayar 2 gelas'],
            'adjacent written numbers are separate candidates' => ['25.000 30.000', 30000, '25.000'],
            'seratus with currency word' => ['seratus rupiah', 100, ''],
            'seratus with currency word and description' => ['seratus rupiah beli 2', 100, 'beli 2'],
            'composite digit multipliers' => ['1jt 500rb', 1500000, ''],
            'composite spoken multipliers' => ['1 juta 500 ribu', 1500000, ''],
            'composite millions and thousands' => ['7 juta 250 ribu', 7250000, ''],
            'composite digit and spoken hundreds' => ['1 juta 2 ratus ribu', 1200000, ''],
            'hundreds after a thousand group' => ['25 ribu 2 ratus', 25200, ''],
            'text without any number' => ['tanpa angka sama sekali', null, 'tanpa angka sama sekali'],
            'empty text' => ['', null, ''],
        ];
    }

    #[DataProvider('unsafeNumbers')]
    public function test_it_ignores_unsafe_numbers_without_raising_a_warning(string $input): void
    {
        $warnings = [];

        set_error_handler(function (int $severity, string $message) use (&$warnings): bool {
            $warnings[] = $message;

            return true;
        });

        try {
            $result = (new AmountExtractor)->extract($input);
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $warnings);
        $this->assertNull($result['amount']);
        $this->assertSame($input, $result['cleaned']);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unsafeNumbers(): array
    {
        return [
            'above php int max' => ['99999999999999999999'],
            'above php int max with a spoken word' => ['99999999999999999999 seratus'],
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
            'quantity after amount' => ['makan 25 ribu 2 orang', '25 ribu'],
            'no amount' => ['tanpa angka sama sekali', null],
        ];
    }
}
