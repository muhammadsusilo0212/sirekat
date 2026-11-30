<?php

namespace App\Services\Ocr;

use App\Models\HasilExtraction;

class SuratPengantarParser
{
    public static function process($hasilOcr, $ocrText)
    {
        /*
        |--------------------------------------------------------------------------
        | DECODE JSON OCR
        |--------------------------------------------------------------------------
        */

        $ocrData = json_decode($ocrText, true);

        if (!$ocrData || !is_array($ocrData)) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | HELPER AMBIL TEXT
        |--------------------------------------------------------------------------
        */

        $getText = function ($index) use ($ocrData) {

            return strtoupper(
                trim(
                    $ocrData[$index]['text']
                    ?? ''
                )
            );
        };

        $getScore = function ($index) use ($ocrData) {

            return round(
                (
                    $ocrData[$index]['score']
                    ?? 0
                ) * 100,
                2
            );
        };

        /*
        |--------------------------------------------------------------------------
        | LOOP OCR
        |--------------------------------------------------------------------------
        */

        foreach ($ocrData as $i => $item) {

            $text  = $getText($i);
            $score = $getScore($i);



            /*
            |--------------------------------------------------------------------------
            | KECAMATAN
            |--------------------------------------------------------------------------
            */

            if (str_starts_with($text, 'KECAMATAN')) {

                $kecamatan = trim(
                    preg_replace(
                        '/^KECAMATAN\s*:?\s*/i',
                        '',
                        $text
                    )
                );

                if ($kecamatan !== '') {

                    HasilExtraction::create([
                        'hasil_ocr_id' => $hasilOcr->id,
                        'field_name'   => 'kecamatan',
                        'field_value'  => $kecamatan,
                        'confidence'   => $score,
                        'is_valid'     => 1
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | NOMOR SURAT
            |--------------------------------------------------------------------------
            */

            if ($text == 'NOMOR') {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nomor_surat',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | TANGGAL SURAT
            |--------------------------------------------------------------------------
            */

            if (
                preg_match(
                    '/\b(\d{1,2})\s*[-\/\.]\s*(\d{1,2})\s*[-\/\.]\s*(\d{4})\b/',
                    $text,
                    $match
                )
            ) {

                $tanggalSurat =
                    str_pad($match[1], 2, '0', STR_PAD_LEFT)
                    . '-'
                    . str_pad($match[2], 2, '0', STR_PAD_LEFT)
                    . '-'
                    . $match[3];

                /*
                * Tanggal surat biasanya berada pada bagian
                * awal surat, sebelum bagian SIFAT / KEPADA.
                * Tanggal yang muncul setelah bagian tersebut
                * tidak dianggap sebagai tanggal surat.
                */
                $isBagianAwal = true;

                foreach ($ocrData as $j => $item) {

                    if ($j >= $i) {
                        break;
                    }

                    $previousText = strtoupper(
                        trim($item['text'] ?? '')
                    );

                    if (
                        $previousText === 'SIFAT' ||
                        str_contains($previousText, 'KEPADA')
                    ) {
                        $isBagianAwal = false;
                        break;
                    }
                }

                if ($isBagianAwal) {

                    HasilExtraction::updateOrCreate(
                        [
                            'hasil_ocr_id' => $hasilOcr->id,
                            'field_name'   => 'tanggal_surat'
                        ],
                        [
                            'field_value' => $tanggalSurat,
                            'confidence'  => $score,
                            'is_valid'    => 1
                        ]
                    );
                }
            }
            
            /*
            |--------------------------------------------------------------------------
            | NAMA BAYI
            |--------------------------------------------------------------------------
            */

            if ($text == 'NAMA') {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nama_bayi',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }


            /*nik semua sama, jadi harus dicek nama sebelumnya untuk bedain nik bayi, ayah, ibu 
            |--------------------------------------------------------------------------
            */
            if ($text == 'NIK') {

            $prev1 = $getText($i - 1);
            $prev2 = $getText($i - 2);

            /*
            |--------------------------------------------------------------------------
            | NIK BAYI
            |--------------------------------------------------------------------------
            */

            if (

                (
                    str_contains($prev1, 'NAMA')
                    ||
                    str_contains($prev2, 'NAMA')
                )

                &&

                !str_contains($prev1, 'AYAH')
                &&

                !str_contains($prev2, 'AYAH')

                &&

                !str_contains($prev1, 'IBU')

                &&

                !str_contains($prev2, 'IBU')

            ) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                // validasi NIK 16 digit
                if (preg_match('/^[0-9]{16}$/', $value)) {

                    HasilExtraction::create([

                        'hasil_ocr_id' => $hasilOcr->id,
                        'field_name'   => 'nik_bayi',
                        'field_value'  => $value,
                        'confidence'   => $getScore($i + 1),
                        'is_valid'     => 1

                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | NIK AYAH
            |--------------------------------------------------------------------------
            */

            if (
                str_contains($prev1, 'NAMA AYAH')
                ||
                str_contains($prev2, 'NAMA AYAH')
            ) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nik_ayah',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | NIK IBU
            |--------------------------------------------------------------------------
            */

            if (
                str_contains($prev1, 'NAMA IBU')
                ||
                str_contains($prev2, 'NAMA IBU')
            ) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nik_ibu',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }
        }

            /*
            |--------------------------------------------------------------------------
            | JENIS KELAMIN
            |--------------------------------------------------------------------------
            */

            if (
                    str_contains($text, 'JENIS KELAMIN') ||
                    str_contains($text, 'JENLS KELAMIN')
                ) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'jenis_kelamin',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | TEMPAT TANGGAL LAHIR
            |--------------------------------------------------------------------------
            */

            if (
                str_contains($text, 'TEMPAT/TGL')
                ||
                str_contains($text, 'TEMPAT/TANGGAL')
            ) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                $value = str_replace(
                    'BENGAKALIS',
                    'BENGKALIS',
                    $value
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'tempat_tgl_lahir',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ANAK KE
            |--------------------------------------------------------------------------
            */

            if (str_contains($text, 'ANAK KE')) {

            $value = '';
            $confidence = 0;

            for ($j = $i + 1; $j < count($ocrData); $j++) {

                $candidate = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($j)
                    )
                );

                if ($candidate === '') {
                    continue;
                }

                /*
                * Anak Ke harus berupa angka.
                * Contoh OCR:
                *
                * Anak Ke
                * : 1
                *
                * atau:
                *
                * Anak Ke
                * :
                * 4
                */
                if (preg_match('/^\d+$/', $candidate)) {

                    $value = $candidate;
                    $confidence = $getScore($j);
                    break;
                }

                /*
                * Jika sudah menemukan field berikutnya,
                * berarti nilai Anak Ke tidak ditemukan.
                */
                if (
                    str_contains($candidate, 'NAMA AYAH') ||
                    str_contains($candidate, 'NAMA IBU') ||
                    str_contains($candidate, 'NIK')
                ) {
                    break;
                }
            }

            if ($value !== '') {

                HasilExtraction::updateOrCreate(
                    [
                        'hasil_ocr_id' => $hasilOcr->id,
                        'field_name'   => 'anak_ke'
                    ],
                    [
                        'field_value' => $value,
                        'confidence'  => $confidence,
                        'is_valid'    => 1
                    ]
                );
            }
        }

            /*
            |--------------------------------------------------------------------------
            | NAMA AYAH
            |--------------------------------------------------------------------------
            */

            if (str_contains($text, 'NAMA AYAH')) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nama_ayah',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

           
            /*
            |--------------------------------------------------------------------------
            | NAMA IBU
            |--------------------------------------------------------------------------
            */

            if (str_contains($text, 'NAMA IBU')) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'nama_ibu',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            
            /*
            |--------------------------------------------------------------------------
            | STATUS PERKAWINAN
            |--------------------------------------------------------------------------
            */

            if (str_contains($text, 'STATUS PERKAWINAN')) {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'status_perkawinan',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ALAMAT
            |--------------------------------------------------------------------------
            */

            if ($text == 'ALAMAT') {

                $value = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i + 1)
                    )
                );

                $value = str_replace(
                    'KML',
                    'KM.',
                    $value
                );

                HasilExtraction::create([

                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name'   => 'alamat',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }                      
        }
   
    }
}