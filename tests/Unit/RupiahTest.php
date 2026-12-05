<?php

namespace Tests\Unit;

use App\Support\Rupiah;
use PHPUnit\Framework\TestCase;

class RupiahTest extends TestCase
{
    public function test_it_formats_full_rupiah(): void
    {
        $this->assertSame('Rp573.355', Rupiah::format(573355));
        $this->assertSame('Rp0', Rupiah::format(0));
        $this->assertSame('Rp1.000.000', Rupiah::format(1000000));
    }

    public function test_it_formats_short_rupiah(): void
    {
        $this->assertSame('573 rb', Rupiah::formatShort(573355));
        $this->assertSame('1,3 jt', Rupiah::formatShort(1250000));
    }
}
