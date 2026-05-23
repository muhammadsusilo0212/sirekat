<?php

namespace App\Services\Ocr;

class TextNormalizer
{

    /*
    |--------------------------------------------------------------------------
    | GLOBAL OCR TYPO
    |--------------------------------------------------------------------------
    */

    protected static array $globalTypo = [

        // typo OCR umum
        'CNAM' => 'ENAM',
        'SELAH' => 'TELAH',
        'BENGAKALIS' => 'BENGKALIS',
        'PENCATATAN SIPL' => 'PENCATATAN SIPIL',
        'PEMCRINTAH' => 'PEMERINTAH',

        // typo OCR dataset nyata
        'TGI' => 'TGL',
        'KELAHIRAH' => 'KELAHIRAN',

        // typo tanggal
        ' OT ' => ' 07 ',
        ' O7 ' => ' 07 ',

        // typo kecamatan
        'TALNG MUANDAU' => 'TALANG MUANDAU',

        

    ];

    /*
    |--------------------------------------------------------------------------
    | OCR SYMBOL NORMALIZATION
    |--------------------------------------------------------------------------
    */

    protected static array $symbolReplace = [

        '?' => ':',
        '£' => ':',
        '€' => 'E',
        '¥' => 'Y',

        '“' => '',
        '”' => '',

        '‘' => '',
        '’' => '',

        '|' => 'I',

        '—' => '-',
        '–' => '-',

    ];

    /*
    |--------------------------------------------------------------------------
    | NORMALIZE
    |--------------------------------------------------------------------------
    */

    public static function normalize($text)
    {

        if (!$text) {
            return $text;
        }
        

        /*
        |--------------------------------------------------------------------------
        | UPPERCASE
        |--------------------------------------------------------------------------
        */

        $text = strtoupper($text);

        /*
        |--------------------------------------------------------------------------
        | SYMBOL NORMALIZATION
        |--------------------------------------------------------------------------
        */

        $text = str_replace(

            array_keys(self::$symbolReplace),
            array_values(self::$symbolReplace),
            $text

        );

        /*
        |--------------------------------------------------------------------------
        | GLOBAL TYPO NORMALIZATION
        |--------------------------------------------------------------------------
        */

        $text = str_replace(

            array_keys(self::$globalTypo),
            array_values(self::$globalTypo),
            $text

        );

        /*
        |--------------------------------------------------------------------------
        | DOCUMENT NORMALIZATION
        |--------------------------------------------------------------------------
        */

        $text = self::normalizeSuratPengantar($text);


            
        $text = self::normalizeNomorSurat($text);
        

        /*
        |--------------------------------------------------------------------------
        | SPASI
        |--------------------------------------------------------------------------
        */

        // hapus spasi berlebih
        $text = preg_replace(
            '/[ \t]+/',
            ' ',
            $text
        );

        // rapikan newline
        $text = preg_replace(
            '/ *\n */',
            "\n",
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | BARIS
        |--------------------------------------------------------------------------
        */

        $text = preg_replace(
            "/(\r\n|\r|\n)+/",
            "\n",
            $text
        );

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI KECAMATAN
        |--------------------------------------------------------------------------
        */

        preg_match_all(

            '/KECAMATAN\s+([A-Z\s]+?)(?:\n|RT|RW|TELEPON)/',

            $text,

            $matches

        );

        if (isset($matches[1])) {

            foreach ($matches[1] as $found) {

                $clean = trim($found);

                $normalized = self::normalizeKecamatan($clean);

                $text = str_replace(

                    $clean,

                    $normalized,

                    $text

                );
            }
        }

        return trim($text);
    }

    /*
    |--------------------------------------------------------------------------
    | SURAT PENGANTAR NORMALIZER
    |--------------------------------------------------------------------------
    */

    private static function normalizeSuratPengantar($text)
{

    $replace = [

        // nomor surat
        '47M' => '470/',
        '20261164' => '2026/164',

        // OCR field
        'NOMOR -' => 'NOMOR :',
        'SIFAT 3' => 'SIFAT :',
        'HAL 2' => 'HAL :',

        // OCR alamat
        '31.' => 'JL.',
        'ABD,' => 'ABD.',

        // OCR header
        'KY KECAMATAN' => 'KECAMATAN',

        // OCR NIP
        'FP. NIP' => 'PLT. NIP',
        '19970)' => '199703',

        // OCR tanda baca
        'KM,' => 'KM.',
        'KELAHIRAN,' => 'KELAHIRAN.',
        'DISAMPAIKAN,' => 'DISAMPAIKAN.',
        'DINAS,' => 'DINAS.',

        // OCR gelar
        ' EM ' => ' S.E ',

    ];

    return str_replace(

        array_keys($replace),
        array_values($replace),
        $text

    );
}

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI KECAMATAN
    |--------------------------------------------------------------------------
    */

    private static function normalizeKecamatan($text)
    {

        $kecamatanList = [

            'BENGKALIS',
            'BANTAN',
            'BUKIT BATU',
            'SIAK KECIL',
            'RUPAT',
            'RUPAT UTARA',
            'MANDAU',
            'PINGGIR',
            'BATHIN SOLAPAN',
            'TALANG MUANDAU',
            'BANDAR LAKSAMANA',

        ];

        foreach ($kecamatanList as $kecamatan) {

            similar_text(
                $text,
                $kecamatan,
                $percent
            );

            if ($percent >= 75) {

                return $kecamatan;
            }
        }

        return $text;
    }
/*
    |--------------------------------------------------------------------------
    | NORMALISASI NOMOR SURAT
    |--------------------------------------------------------------------------
    */

    private static function normalizeNomorSurat($text)
    {
        preg_match(

            '/470\/DKPS\-UPT\/TM\/(\d{4})\/(\d{1,4})/i',

            $text,

            $match

        );

        if (isset($match[1]) && isset($match[2])) {

            $tahun = $match[1];
            $nomor = $match[2];

            $fixed = "470/DKPS-UPT/TM/{$tahun}/{$nomor}";

            $text = preg_replace(

                '/470\/DKPS\-UPT\/TM\/\d{4}\/\d+(?:\/\d+)?/i',

                $fixed,

                $text

            );
        }

        return $text;
    }

}