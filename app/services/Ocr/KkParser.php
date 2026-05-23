<?php

namespace App\Services\Ocr;

use App\Models\HasilExtraction;
use App\Models\KkAnggota;

class KkParser
{
    public static function process($ocr, $text)
    {
        /*
        |--------------------------------------------------------------------------
        | CLEAN TEXT
        |--------------------------------------------------------------------------
        */

        $cleanText = strtoupper($text);

        /*
        |--------------------------------------------------------------------------
        | NOMOR KK
        |--------------------------------------------------------------------------
        */

        preg_match(

            '/\b\d{16}\b/',

            $cleanText,

            $matchNomorKk

        );

        if(isset($matchNomorKk[0])){

            HasilExtraction::create([

                'hasil_ocr_id' => $ocr->id,

                'field_name' => 'nomor_kk',

                'field_value' => $matchNomorKk[0],

                'confidence' => 95,

                'is_valid' => true

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | NAMA KEPALA KELUARGA
        |--------------------------------------------------------------------------
        */

        preg_match(

            '/NAMA\s+KEPALA\s+KELUARGA\s*[:\-]?\s*(.+)/i',

            $text,

            $matchNamaKk

        );

        if(isset($matchNamaKk[1])){

            HasilExtraction::create([

                'hasil_ocr_id' => $ocr->id,

                'field_name' => 'nama_kepala_keluarga',

                'field_value' => trim($matchNamaKk[1]),

                'confidence' => 90,

                'is_valid' => true

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | ALAMAT
        |--------------------------------------------------------------------------
        */

        preg_match(

            '/ALAMAT\s*[:\-]?\s*(.+)/i',

            $text,

            $matchAlamat

        );

        if(isset($matchAlamat[1])){

            HasilExtraction::create([

                'hasil_ocr_id' => $ocr->id,

                'field_name' => 'alamat',

                'field_value' => trim($matchAlamat[1]),

                'confidence' => 85,

                'is_valid' => true

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | STATUS PERKAWINAN
        |--------------------------------------------------------------------------
        */

        preg_match(

            '/\b(

            KAWIN\s+TERCATAT|

            KAWIN\s+BELUM\s+TERCATAT|

            KAWIN\s+TIDAK\s+TERCATAT|

            BELUM\s+KAWIN|

            CERAI\s+HIDUP\s+TERCATAT|

            CERAI\s+HIDUP|

            CERAI\s+MATI\s+TERCATAT|

            CERAI\s+MATI

            )\b/ix',

            $cleanText,

            $matchStatus

        );

        if(isset($matchStatus[0])){

            HasilExtraction::create([

                'hasil_ocr_id' => $ocr->id,

                'field_name' => 'status_perkawinan',

                'field_value' => trim($matchStatus[0]),

                'confidence' => 80,

                'is_valid' => true

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | KK TABLE PARSER
        |--------------------------------------------------------------------------
        */

        $lines = preg_split(

            '/\r\n|\r|\n/',

            $text

        );

        $namaAyah = null;

        $namaIbu = null;

        foreach($lines as $line){

            $line = trim(
                preg_replace(
                    '/\s+/',
                    ' ',
                    $line
                )
            );

            if(strlen($line) < 20){

                continue;

            }

            preg_match(

                '/\b\d{16}\b/',

                $line,

                $nikMatch

            );

            if(isset($nikMatch[0])){

                $nik = $nikMatch[0];

                $parts = explode($nik, $line);

                $nama = trim(

                    preg_replace(

                        '/^\d+\s*/',

                        '',

                        $parts[0]

                    )

                );

                $statusHubungan = null;

                if(
                    str_contains(
                        strtoupper($line),
                        'KEPALA KELUARGA'
                    )
                ){

                    $statusHubungan =
                        'KEPALA KELUARGA';

                    $namaAyah = $nama;

                }

                elseif(
                    str_contains(
                        strtoupper($line),
                        'ISTRI'
                    )
                ){

                    $statusHubungan =
                        'ISTRI';

                    $namaIbu = $nama;

                }

                elseif(
                    str_contains(
                        strtoupper($line),
                        'ANAK'
                    )
                ){

                    $statusHubungan =
                        'ANAK';

                }

                /*
                |--------------------------------------------------------------------------
                | SIMPAN ANGGOTA
                |--------------------------------------------------------------------------
                */

                KkAnggota::create([

                    'hasil_ocr_id' => $ocr->id,

                    'nama' => $nama,

                    'nik' => $nik,

                    'status_hubungan' => $statusHubungan,

                    'ayah' => $namaAyah,

                    'ibu' => $namaIbu,

                    'confidence' => 85,

                    'is_valid' => true

                ]);

            }

        }

    }
}