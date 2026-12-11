<?php

namespace App\Support;

/** Tiny helper so every page formats prices the same way. */
final class Money
{
    public const SYMBOL = '₱';

    public static function format(float $amount): string
    {
        return self::SYMBOL.number_format($amount, 2);
    }
}
