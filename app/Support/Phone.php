<?php

namespace App\Support;

class Phone
{
    /** "+880 1711-000000" and "01711000000" are the same number. */
    public static function normalize(?string $phone): string
    {
        $phone = preg_replace('/[\s\-().]+/', '', (string) $phone);

        return preg_replace('/^\+?880(?=1\d{9}$)/', '0', $phone);
    }
}
