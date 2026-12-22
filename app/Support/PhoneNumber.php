<?php

namespace App\Support;

class PhoneNumber
{
    /**
     * Reduce an Indian mobile number to its 10 digits (strips spaces, +91 and a leading 0).
     */
    public static function normalize(mixed $raw): ?string
    {
        if (! is_string($raw) && ! is_numeric($raw)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits === '' ? null : $digits;
    }
}
