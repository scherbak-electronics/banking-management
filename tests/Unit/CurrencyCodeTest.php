<?php

namespace Tests\Unit;

use App\Support\CurrencyCode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CurrencyCodeTest extends TestCase
{
    #[DataProvider('currencyCodes')]
    public function test_it_normalizes_iso_4217_codes(int|string $input, string $expected): void
    {
        $this->assertSame($expected, CurrencyCode::normalize($input));
    }

    public static function currencyCodes(): array
    {
        return [
            [980, 'UAH'],
            ['840', 'USD'],
            [978, 'EUR'],
            ['UAH', 'UAH'],
        ];
    }
}
