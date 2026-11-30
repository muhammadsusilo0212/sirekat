<?php

namespace App\Services\Ocr;

use App\Models\HasilExtraction;

class KkParser
{
    public static function process($ocr, $text)
    {
        /*
        |--------------------------------------------------------------------------
        | DECODE JSON OCR
        |--------------------------------------------------------------------------
        */

        $data = json_decode($ocr->hasil_text, true);

        if (!$data || !is_array($data)) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | SIAPKAN DATA OCR
        |--------------------------------------------------------------------------
        */

        $lines = [];

        foreach ($data as $item) {

            $value = trim(
                $item['text']
                ?? $item['TEXT']
                ?? ''
            );

            $score = $item['score']
                ?? $item['SCORE']
                ?? 0;

            if ($value === '') {
                continue;
            }

            $lines[] = [
                'text' => strtoupper($value),
                'score' => (float) $score
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | NOMOR KK
        |--------------------------------------------------------------------------
        */

        foreach ($lines as $line) {

            $value = preg_replace('/\D/', '', $line['text']);

            if (preg_match('/^\d{16}$/', $value)) {

                self::saveField(
                    $ocr,
                    'nomor_kk',
                    $value,
                    $line['score']
                );

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DESA / KELURAHAN
        |--------------------------------------------------------------------------
        */

        foreach ($lines as $index => $line) {

            $label = self::normalize($line['text']);

            if (
                str_contains($label, 'DESAKELURAHAN') ||
                str_contains($label, 'DESAKOTURAHAN') ||
                str_contains($label, 'DESA/KELURAHAN')
            ) {

                $result = self::getNextValue(
                    $lines,
                    $index
                );

                if ($result) {

                    self::saveField(
                        $ocr,
                        'desa_kelurahan',
                        $result['text'],
                        $result['score']
                    );
                }

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KECAMATAN
        |--------------------------------------------------------------------------
        */

        foreach ($lines as $index => $line) {

            $label = self::normalize($line['text']);

            if (
                str_contains($label, 'KECAMATAN') ||
                str_contains($label, 'KCEMGTENT')
            ) {

                $result = self::getNextValue(
                    $lines,
                    $index
                );

                if ($result) {

                    self::saveField(
                        $ocr,
                        'kecamatan',
                        $result['text'],
                        $result['score']
                    );
                }

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ALAMAT
        |--------------------------------------------------------------------------
        */

        foreach ($lines as $index => $line) {

            $label = self::normalize($line['text']);

            if (
                $label === 'ALAMAT' ||
                $label === 'ALARUT'
            ) {

                $result = self::getNextValue(
                    $lines,
                    $index
                );

                if ($result) {

                    self::saveField(
                        $ocr,
                        'alamat',
                        $result['text'],
                        $result['score']
                    );
                }

                break;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL NILAI SETELAH LABEL
    |--------------------------------------------------------------------------
    */

    private static function getNextValue($lines, $index)
    {
        /*
        | Contoh OCR:
        |
        | DesaKoturahan
        | :TASIK TEBING SERA
        |
        | atau:
        |
        | Kecamatan
        | : TALANG MUANDAU
        */

        $current = $lines[$index];

        if (str_contains($current['text'], ':')) {

            $parts = explode(
                ':',
                $current['text'],
                2
            );

            $value = trim($parts[1]);

            if ($value !== '') {

                return [
                    'text' => $value,
                    'score' => $current['score']
                ];
            }
        }

        $next = $lines[$index + 1] ?? null;

        if (!$next) {
            return null;
        }

        $value = trim(
            str_replace(':', '', $next['text'])
        );

        if ($value === '') {
            return null;
        }

        return [
            'text' => $value,
            'score' => $next['score']
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI LABEL OCR
    |--------------------------------------------------------------------------
    */

    private static function normalize($value)
    {
        $value = strtoupper(trim($value));

        $value = str_replace(
            [
                'DESAKOTURAHAN',
                'DESA KOTURAHAN',
                'KXCEMGTENT'
            ],
            [
                'DESAKELURAHAN',
                'DESAKELURAHAN',
                'KECAMATAN'
            ],
            $value
        );

        $value = str_replace(
                '/',
                '',
                $value
                    );

        $value = preg_replace(
            '/\s+/',
            '',
            $value
        );

        return $value;
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN HASIL OCR
    |--------------------------------------------------------------------------
    */

    private static function saveField(
        $ocr,
        $fieldName,
        $fieldValue,
        $confidence
    ) {

        if (empty(trim((string) $fieldValue))) {
            return;
        }

        /*
        | OCR score:
        | 0.95 → 95
        | 0.98 → 98
        */

        $confidence = (float) $confidence;

        if ($confidence <= 1) {
            $confidence *= 100;
        }

        $confidence = round(
            $confidence,
            2
        );

        HasilExtraction::updateOrCreate(
            [
                'hasil_ocr_id' => $ocr->id,
                'field_name' => $fieldName
            ],
            [
                'field_value' => trim($fieldValue),
                'confidence' => $confidence,
                'is_valid' => true
            ]
        );
    }
}