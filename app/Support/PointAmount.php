<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

final class PointAmount
{
    public const SCALE = 10000;

    public static function units(string|int $value): int
    {
        $value = (string) $value;
        if (! preg_match('/^-?\d{1,10}(?:\.\d{1,4})?$/D', $value)) {
            throw ValidationException::withMessages(['points' => 'Poin harus berupa angka dengan maksimal 4 desimal.']);
        }
        $negative = str_starts_with($value, '-');
        $parts = explode('.', ltrim($value, '-'));
        $units = (int) $parts[0] * self::SCALE + (int) str_pad($parts[1] ?? '', 4, '0');

        return $negative ? -$units : $units;
    }

    public static function label(int $units): string
    {
        return str_replace('.', ',', self::display($units));
    }

    public static function display(int $units): string
    {
        $abs = abs($units);
        $fraction = rtrim(str_pad((string) ($abs % self::SCALE), 4, '0', STR_PAD_LEFT), '0');

        return ($units < 0 ? '-' : '').intdiv($abs, self::SCALE).($fraction === '' ? '' : '.'.$fraction);
    }
}
