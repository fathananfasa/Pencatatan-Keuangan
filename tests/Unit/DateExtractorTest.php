<?php

namespace Tests\Unit;

use App\Services\Voice\DateExtractor;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class DateExtractorTest extends TestCase
{
    private DateExtractor $extractor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->extractor = new DateExtractor;
    }

    public function test_kemarin_becomes_yesterday(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-05 09:00', 'Asia/Jakarta'));
        $result = $this->extractor->extract('makan 25 ribu kemarin');
        $this->assertSame('2026-12-04', $result['date']->format('Y-m-d'));
        $this->assertSame('makan 25 ribu', $result['cleaned']);
    }

    public function test_tanggal_3_uses_current_month(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-05', 'Asia/Jakarta'));
        $this->assertSame('2026-12-03', $this->extractor->extract('tanggal 3 makan')['date']->format('Y-m-d'));
    }

    public function test_no_date_means_today(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-05', 'Asia/Jakarta'));
        $this->assertSame('2026-12-05', $this->extractor->extract('makan 25 ribu')['date']->format('Y-m-d'));
    }
}
