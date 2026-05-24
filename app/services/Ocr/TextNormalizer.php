<?php

namespace App\Services\Ocr;

class TextNormalizer
{

    /*
    |--------------------------------------------------------------------------
    | TYPO OCR GLOBAL
    |--------------------------------------------------------------------------
    */

    protected static array $globalTypo = [

        // KK
        'LAKH-LAK'             => 'LAKI-LAKI',
        'LAKHAK'               => 'LAKI-LAKI',
        'PEREMPUAH'            => 'PEREMPUAN',
        'KAWN'                 => 'KAWIN',

        'BELUMTIDAK BEXERJA'  => 'BELUM/TIDAK BEKERJA',
        'BELUMTIDAK BEKERJA'  => 'BELUM/TIDAK BEKERJA',

        'SLTASEDERAJAT'       => 'SLTA SEDERAJAT',

        'DIPLOMA III'         => 'DIPLOMA 3',
        'DIPLOMA 1II'         => 'DIPLOMA 3',

        'TIDAK/BELUM SEKOLAH' => 'BELUM SEKOLAH',

        // surat pengantar
        'KELAHIRAH'           => 'KELAHIRAN',
        'PENCATATAN SIPL'     => 'PENCATATAN SIPIL',
        'PEMCRINTAH'          => 'PEMERINTAH',

    ];

    /*
    |--------------------------------------------------------------------------
    | NORMALIZE
    |--------------------------------------------------------------------------
    */

    public static function normalize($text)
    {

        if (!$text) {
            return '';
        }

        /*
        |--------------------------------------------------------------------------
        | CLEAN UTF
        |--------------------------------------------------------------------------
        */

        $text = trim($text);

        $text = preg_replace(
            '/[\x00-\x1F\x7F-\x9F]/u',
            '',
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | AMBIL TEXT DARI RAW OCR JSON
        |--------------------------------------------------------------------------
        */

        preg_match_all(
            '/"text"\s*:\s*"([^"]+)"/i',
            $text,
            $matches
        );

        if (!empty($matches[1])) {

            $text = implode("\n", $matches[1]);

        }

        /*
        |--------------------------------------------------------------------------
        | UPPERCASE
        |--------------------------------------------------------------------------
        */

        $text = strtoupper($text);

        /*
        |--------------------------------------------------------------------------
        | TYPO NORMALIZATION
        |--------------------------------------------------------------------------
        */

        $text = str_replace(

            array_keys(self::$globalTypo),
            array_values(self::$globalTypo),
            $text

        );

        /*
        |--------------------------------------------------------------------------
        | REMOVE OCR NOISE
        |--------------------------------------------------------------------------
        */

        $noise = [

            '{',
            '}',
            '[',
            ']',
            '"',

            'DUWWW',
            '()',
            '(1)',
            '(2)',
            '(3)',
            '(4)',
            '(5)',
            '(6)',
            '(7)',
            '(8)',
            '(9)',

        ];

        $text = str_replace($noise, '', $text);

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI FIELD KK
        |--------------------------------------------------------------------------
        */

        $kkFields = [

            'NAMA KEPALA KELUARGA',
            'ALAMAT',
            'RT/RW',
            'DESA/KELURAHAN',
            'KECAMATAN',
            'KABUPATEN/KOTA',
            'PROVINSI',
            'KODE POS',

        ];

        foreach ($kkFields as $field) {

            $text = preg_replace(

                '/' . preg_quote($field, '/') . '\s*:/',

                "\n" . $field . ' : ',

                $text

            );

        }

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI SURAT PENGANTAR
        |--------------------------------------------------------------------------
        */

        $suratFields = [

            'NOMOR',
            'NAMA',
            'NIK',
            'TEMPAT LAHIR',
            'TANGGAL LAHIR',

        ];

        foreach ($suratFields as $field) {

            $text = preg_replace(

                '/' . preg_quote($field, '/') . '\s*:/',

                "\n" . $field . ' : ',

                $text

            );

        }

        /*
        |--------------------------------------------------------------------------
        | FIX NOMOR KK / NIK
        |--------------------------------------------------------------------------
        */

        // gabungkan angka terpisah
        $text = preg_replace(
            '/(\d)\s+(\d)/',
            '$1$2',
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | REMOVE DOUBLE TITIK
        |--------------------------------------------------------------------------
        */

        $text = preg_replace(
            '/:+/',
            ':',
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | RAPIIKAN SPASI
        |--------------------------------------------------------------------------
        */

        $text = preg_replace(
            '/[ \t]+/',
            ' ',
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | RAPIIKAN BARIS
        |--------------------------------------------------------------------------
        */

        $text = preg_replace(
            "/(\r\n|\r|\n)+/",
            "\n",
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | REMOVE EMPTY LINE
        |--------------------------------------------------------------------------
        */

        $lines = explode("\n", $text);

        $cleanLines = [];

        foreach ($lines as $line) {

            $line = trim($line);

            if (!empty($line)) {

                $cleanLines[] = $line;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | FINAL TEXT
        |--------------------------------------------------------------------------
        */

        $text = implode("\n", $cleanLines);

        return trim($text);

    }

}