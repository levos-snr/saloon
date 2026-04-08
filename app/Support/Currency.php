<?php

namespace App\Support;

class Currency
{
    public static function kes(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'KSh ' . number_format($value, 2);
    }
}

