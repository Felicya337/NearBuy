<?php

namespace App\Support;

class Phone
{
    /** +62812..., 62812..., 812... semuanya jadi 0812... */
    public static function normalize(string $raw): string
    {
        $d = preg_replace('/\D+/', '', $raw);

        if (str_starts_with($d, '62')) {
            return '0' . substr($d, 2);
        }
        if (str_starts_with($d, '8')) {
            return '0' . $d;
        }
        return $d;
    }
}
