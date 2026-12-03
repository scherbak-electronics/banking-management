<?php

namespace App\Support;

class CurrencyCode
{
    private const NUMERIC_TO_ALPHA = [
        '826' => 'GBP',
        '840' => 'USD',
        '978' => 'EUR',
        '980' => 'UAH',
        '985' => 'PLN',
    ];

    public static function normalize(int|string|null $code): string
    {
        $value = (string) $code;

        return self::NUMERIC_TO_ALPHA[$value] ?? $value;
    }
}
