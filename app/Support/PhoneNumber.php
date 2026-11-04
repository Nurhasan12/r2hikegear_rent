<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

final class PhoneNumber
{
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/[\s()+-]/', '', $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }
        if (! preg_match('/^628[0-9]{8,11}$/D', $digits)) {
            throw ValidationException::withMessages(['phone' => 'Masukkan nomor HP Indonesia yang valid (08 atau +62).']);
        }

        return $digits;
    }
}
