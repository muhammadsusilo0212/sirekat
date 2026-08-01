<?php

namespace App\Services;

class LevenshteinService
{
    /**
     * Menghitung similarity (%) menggunakan Levenshtein Distance.
     */
    public static function similarity(?string $source, ?string $target): float
    {
        $source = self::normalize($source);
        $target = self::normalize($target);

        if ($source === '' || $target === '') {
            return 0;
        }

        if ($source === $target) {
            return 100;
        }

        $distance = levenshtein($source, $target);

        $max = max(strlen($source), strlen($target));

        if ($max == 0) {
            return 100;
        }

        return round(
            (1 - ($distance / $max)) * 100,
            2
        );
    }

    /**
     * Normalisasi sederhana sebelum dibandingkan.
     */
    protected static function normalize(?string $text): string
    {
        $text = strtoupper(trim($text ?? ''));

        // rapikan spasi
        $text = preg_replace('/\s+/', ' ', $text);

        return $text;
    }
}