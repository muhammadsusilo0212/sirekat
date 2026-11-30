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
        $kecamatanTerpilih = null;
        $confidenceKecamatan = 0;
        $kecamatanDariKop = false;
        foreach ($ocrData as $i => $item) {

            $text  = $getText($i);
            $score = $getScore($i);


            /*
            |--------------------------------------------------------------------------
            | KECAMATAN
            |--------------------------------------------------------------------------
            */

            if (
                str_contains($text, 'KECAMATAN') ||
                str_contains($text, 'KECAMATEN') ||
                str_contains($text, 'KCEMATAN')
            ) {
                if (
                    preg_match(
                        '/(?:KECAMATAN|KECAMATEN|KCEMATAN)\s*:?\s*(.+)$/i',
                        $text,
                        $match
                    )
                ) {
                    $kecamatan = trim($match[1]);
                    $confidence = $score;

                    // Antisipasi nama kecamatan yang terpisah oleh OCR
                    if (
                        preg_match('/\bBATHIN$/i', $kecamatan)
                    ) {
                        $namaLanjutan = strtoupper(trim($getText($i + 1)));

                        if (
                            in_array(
                                $namaLanjutan,
                                ['ISOLAPAN', 'SOLAPAN', '1SOLAPAN'],
                                true
                            )
                        ) {
                            $kecamatan = 'BATHIN SOLAPAN';
                            $confidence = min($score, $getScore($i + 1));
                        }
                    }

                    // Kop UPT menjadi prioritas utama
                    if (str_contains($text, 'UPT KECAMATAN')) {
                        $kecamatanTerpilih = $kecamatan;
                        $confidenceKecamatan = $confidence;
                        $kecamatanDariKop = true;
                    } elseif (!$kecamatanDariKop && $kecamatanTerpilih === null) {
                        // Sumber lain digunakan sebagai fallback
                        $kecamatanTerpilih = $kecamatan;
                        $confidenceKecamatan = $confidence;
                    }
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
            /*
            |--------------------------------------------------------------------------
            | NIK BAYI, AYAH, DAN IBU
            |--------------------------------------------------------------------------
            */

            // POLA LAMA: label NIK dan nomor berada pada baris terpisah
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
                        str_contains($prev1, 'NAMA') ||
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
                        str_replace(':', '', $getText($i + 1))
                    );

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
                    str_contains($prev1, 'NAMA AYAH') ||
                    str_contains($prev2, 'NAMA AYAH')
                ) {

                    $value = trim(
                        str_replace(':', '', $getText($i + 1))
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
                | TAMBAHAN: NIK AYAH TIDAK TERCANTUM
                |--------------------------------------------------------------------------
                */

                if (
                    $text === 'NIK' &&
                    (
                        $getText($i + 1) === 'NAMA IBU' ||
                        $getText($i + 1) === 'IBU'
                    )
                    &&
                    (
                        $getText($i - 1) === 'AYAH' ||
                        str_contains($getText($i - 1), 'NAMA AYAH')
                    )
                ) {
                    HasilExtraction::updateOrCreate(
                        [
                            'hasil_ocr_id' => $hasilOcr->id,
                            'field_name'   => 'nik_ayah'
                        ],
                        [
                            'field_value' => '',
                            'confidence'  => 0,
                            'is_valid'    => 1
                        ]
                    );
                }
                /*
                |--------------------------------------------------------------------------
                | NIK IBU
                |--------------------------------------------------------------------------
                */

                if (
                    str_contains($prev1, 'NAMA IBU') ||
                    str_contains($prev2, 'NAMA IBU')
                ) {

                    $value = trim(
                        str_replace(':', '', $getText($i + 1))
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
            | POLA TAMBAHAN: NIK IBU DALAM SATU BARIS
            | Contoh: NIK : 1208185910930001
            |--------------------------------------------------------------------------
            */

            if (
                preg_match('/^NIK\s*:\s*([0-9]{16})$/', $text, $match)
            ) {

                $prev1 = $getText($i - 1);
                $prev2 = $getText($i - 2);

                if (
                    $prev1 === 'IBU' ||
                    $prev2 === 'IBU'
                ) {

                    HasilExtraction::updateOrCreate(
                        [
                            'hasil_ocr_id' => $hasilOcr->id,
                            'field_name'   => 'nik_ibu'
                        ],
                        [
                            'field_value' => $match[1],
                            'confidence'  => $score,
                            'is_valid'    => 1
                        ]
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | JENIS KELAMIN
            |--------------------------------------------------------------------------
            */

            if (
                str_contains($text, 'JENIS KELAMIN') ||
                str_contains($text, 'JENLS KELAMIN') ||
                str_contains($text, 'JEALS KELAMIN') ||
                str_contains($text, 'JENIS KELAMN') ||
                str_contains($text, 'JENIS KELAMIN')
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
                ||
                str_contains($text, 'TEMPAT TANGGAL LAHIR')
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
                * Kemungkinan OCR salah membaca
                * angka 1 sebagai huruf I, L,
                * atau karakter garis vertikal.
                */
                if (
                    $candidate === 'I' ||
                    $candidate === 'L' ||
                    $candidate === '|'
                ) {

                    $value = '1';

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

            if (
                str_contains($text, 'NAMA AYAH')
                ||
                $text === 'AYAH'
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
                    'field_name'   => 'nama_ayah',
                    'field_value'  => $value,
                    'confidence'   => $getScore($i + 1),
                    'is_valid'     => 1

                ]);
            }
            /*
            |--------------------------------------------------------------------------
            | TAMBAHAN: NAMA AYAH TIDAK TERCANTUM
            |--------------------------------------------------------------------------
            */

            if (
                (
                    str_contains($text, 'NAMA AYAH') ||
                    $text === 'AYAH'
                )
                &&
                (
                    $getText($i + 1) === 'NIK' ||
                    $getText($i + 1) === ''
                )
            ) {
                HasilExtraction::updateOrCreate(
                    [
                        'hasil_ocr_id' => $hasilOcr->id,
                        'field_name'   => 'nama_ayah'
                    ],
                    [
                        'field_value' => '',
                        'confidence'  => 0,
                        'is_valid'    => 1
                    ]
                );
            }
           
            /*
            |--------------------------------------------------------------------------
            | NAMA IBU
            |--------------------------------------------------------------------------
            */

            if (
                    str_contains($text, 'NAMA IBU')
                    ||
                    $text === 'IBU'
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
            
            /*
            |--------------------------------------------------------------------------
            | ALAMAT TAMBAHAN: NILAI TERBACA SEBELUM LABEL ALAMAT
            |--------------------------------------------------------------------------
            */

            if (
                $text === 'ALAMAT' &&
                $i > 0
            ) {

                $alamatSebelumnya = trim(
                    str_replace(
                        ':',
                        '',
                        $getText($i - 1)
                    )
                );

                // Pastikan teks sebelumnya memiliki ciri alamat
                if (
                    preg_match(
                        '/\b(JL|J1|JALAN|RT|RW|DUSUN|TALANG|KELURAHAN|DESA)\b/i',
                        $alamatSebelumnya
                    )
                ) {

                    HasilExtraction::updateOrCreate(
                        [
                            'hasil_ocr_id' => $hasilOcr->id,
                            'field_name'   => 'alamat'
                        ],
                        [
                            'field_value' => $alamatSebelumnya,
                            'confidence'  => $getScore($i - 1),
                            'is_valid'    => 1
                        ]
                    );
                }
            }
            
        }
   
        // Hapus seluruh hasil Kecamatan lama agar tidak ada duplikat
        HasilExtraction::where('hasil_ocr_id', $hasilOcr->id)
            ->where('field_name', 'kecamatan')
            ->delete();

        // Simpan satu hasil Kecamatan yang sudah diprioritaskan
        if ($kecamatanTerpilih !== null) {

            HasilExtraction::create([
                'hasil_ocr_id' => $hasilOcr->id,
                'field_name'   => 'kecamatan',
                'field_value'  => $kecamatanTerpilih,
                'confidence'   => $confidenceKecamatan,
                'is_valid'     => 1
            ]);
        }


    }
}