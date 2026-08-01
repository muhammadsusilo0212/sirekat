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

        if (!$data) {
            return;
        }

        $lines = [];

        foreach ($data as $item) {

            $ocrText = $item['text']
                ?? $item['TEXT']
                ?? '';

            $ocrScore = $item['score']
                ?? $item['SCORE']
                ?? 0;

            if (!empty(trim($ocrText))) {

                $lines[] = [
                    'text'  => strtoupper(trim($ocrText)),
                    'score' => $ocrScore
                ];
            }
        }

        $texts = array_column($lines, 'text');

        /*
        |--------------------------------------------------------------------------
        | NOMOR KK
        |--------------------------------------------------------------------------
        */

        foreach ($texts as $text) {

            if (preg_match('/^\d{16}$/', $text)) {

                self::saveField(
                    $ocr,
                    'nomor_kk',
                    $text
                );

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KEPALA KELUARGA
        |--------------------------------------------------------------------------
        */

        foreach ($texts as $index => $text) {

            if (str_contains($text, 'NAMA KEPALA KELUARGA')) {

                $nama = $texts[$index + 1] ?? null;

                self::saveField(
                    $ocr,
                    'kepala_keluarga',
                    $nama
                );

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ALAMAT
        |--------------------------------------------------------------------------
        */

        foreach ($texts as $index => $text) {

            if ($text === 'ALAMAT') {

                $alamat = $texts[$index + 1] ?? null;

                self::saveField(
                    $ocr,
                    'alamat',
                    $alamat
                );

                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ANGGOTA KELUARGA
        |--------------------------------------------------------------------------
        */

        $anggotaIndex = 1;

        foreach ($texts as $index => $text) {

            if (!preg_match('/^\d{16}$/', $text)) {
                continue;
            }

            self::saveField(
                $ocr,
                'anggota_' . $anggotaIndex . '_nik',
                $text
            );

            /*
            |--------------------------------------------------------------------------
            | Nama biasanya setelah NIK
            |--------------------------------------------------------------------------
            */

            $nama = $texts[$index + 1] ?? null;

            if (
                $nama &&
                preg_match('/^[A-Z\s\.\']+$/', $nama)
            ) {

                self::saveField(
                    $ocr,
                    'anggota_' . $anggotaIndex . '_nama',
                    $nama
                );
            }

            $anggotaIndex++;
        }
    }

    private static function saveField(
        $ocr,
        $fieldName,
        $fieldValue,
        $confidence = 95
    ) {

        if (empty(trim((string) $fieldValue))) {
            return;
        }

        HasilExtraction::updateOrCreate(

            [
                'hasil_ocr_id' => $ocr->id,
                'field_name'   => $fieldName
            ],

            [
                'field_value' => trim($fieldValue),
                'confidence' => $confidence,
                'is_valid' => true
            ]
        );
    }
}