<?php

namespace App\Services\Ocr;

use App\Models\HasilExtraction;

class SptjmKelahiranParser
{
    public static function process($hasilOcr, $ocrText)
    {
        // Decode JSON OCR
        $ocrData = json_decode($ocrText, true);

        if (!$ocrData || !is_array($ocrData)) {
            return;
        }

        // Ambil seluruh teks OCR
        $texts = [];

        foreach ($ocrData as $item) {
            $texts[] = strtoupper(
                trim($item['text'] ?? '')
            );
        }

        // Helper mengambil confidence
        $getScore = function ($index) use ($ocrData) {
            return round(
                ($ocrData[$index]['score'] ?? 0) * 100,
                2
            );
        };

        // Simpan hasil ekstraksi
        $save = function ($field, $value, $confidence = 0)
            use ($hasilOcr) {

            $value = trim($value);

            if ($value === '') {
                return;
            }

            HasilExtraction::updateOrCreate(
                [
                    'hasil_ocr_id' => $hasilOcr->id,
                    'field_name' => $field
                ],
                [
                    'field_value' => $value,
                    'confidence' => $confidence,
                    'is_valid' => 1
                ]
            );
        };

        // Cari posisi bagian dalam formulir
        $findSection = function ($keyword, $start = 0)
            use ($texts) {

            foreach ($texts as $i => $text) {
                if (
                    $i >= $start &&
                    str_contains($text, $keyword)
                ) {
                    return $i;
                }
            }

            return null;
        };

        // Ambil nama setelah label NAMA sampai label berikutnya
        $getName = function ($start, $end)
            use ($texts, $getScore) {

            if ($start === null || $end === null) {
                return ['', 0];
            }

            $name = [];
            $confidence = [];

            for ($i = $start + 1; $i < $end; $i++) {
                $text = trim($texts[$i]);

                if ($text === '') {
                    continue;
                }

                if (
                    in_array($text, [
                        'NIK',
                        'TEMPAT/TANGGAL LAHIR',
                        'PEKERJAAN',
                        'ALAMAT',
                        'NAMA IBU'
                    ])
                ) {
                    break;
                }

                $name[] = $text;
                $confidence[] = $getScore($i);
            }

            return [
                implode(' ', $name),
                count($confidence)
                    ? round(array_sum($confidence) / count($confidence), 2)
                    : 0
            ];
        };

        /*
        |--------------------------------------------------------------------------
        | BATAS BAGIAN FORMULIR
        |--------------------------------------------------------------------------
        */

        $menyatakan = $findSection('MENYATAKAN BAHWA');

        $anakKandung = $findSection('ADALAH ANAK KANDUNG');

       
        /*
        |--------------------------------------------------------------------------
        | DATA ANAK
        |--------------------------------------------------------------------------
        */

        if ($menyatakan !== null && $anakKandung !== null) {

            $namaLabel = $findSection('NAMA', $menyatakan);

            $nikLabel = $findSection('NIK', $menyatakan);

            if (
                $namaLabel !== null &&
                $nikLabel !== null &&
                $namaLabel < $nikLabel
            ) {
                [$nama, $confidence] = $getName(
                    $namaLabel,
                    $nikLabel
                );

                $save(
                    'nama_bayi',
                    $nama,
                    $confidence
                );
            }

            // Tempat dan tanggal lahir anak
            $lahirLabel = $findSection(
                'TEMPAT/TANGGAL LAHIR',
                $menyatakan
            );

            if (
                $lahirLabel !== null &&
                $lahirLabel < $anakKandung
            ) {
                $batas = $anakKandung;

                $pekerjaan = $findSection(
                    'PEKERJAAN',
                    $lahirLabel
                );

                if (
                    $pekerjaan !== null &&
                    $pekerjaan < $batas
                ) {
                    $batas = $pekerjaan;
                }

                $nilaiLahir = [];

                for (
                    $i = $lahirLabel + 1;
                    $i < $batas;
                    $i++
                ) {
                    if ($texts[$i] !== '') {
                        $nilaiLahir[] = $texts[$i];
                    }
                }

                $gabungan = implode(' ', $nilaiLahir);

                // Cari tanggal lahir
                $bulan = 'JANUARI|FEBRUARI|MARET|APRIL|MEI|JUNI|JULI|AGUSTUS|SEPTEMBER|OKTOBER|NOVEMBER|DESEMBER';

                if (
                    preg_match(
                        '/\b\d{1,2}\s+(?:' . $bulan . ')\s+\d{4}\b/i',
                        $gabungan,
                        $match
                    )
                ) {
                    $tanggal = ucwords(strtolower($match[0]));

                    $save(
                        'tanggal_lahir',
                        $tanggal,
                        $getScore($lahirLabel + 1)
                    );

                    $tempat = trim(
                        str_replace($match[0], '', $gabungan)
                    );

                    $save(
                        'tempat_lahir',
                        $tempat,
                        $getScore($lahirLabel + 1)
                    );
                }
            }
        }

        
        
        /*
        |--------------------------------------------------------------------------
        | DATA IBU
        |--------------------------------------------------------------------------
        */

        if ($anakKandung !== null) {

            // Ambil nama ibu setelah bagian
            // "adalah anak kandung dari"
            $namaIbu = '';
            $confidenceNama = 0;

            for (
                $i = $anakKandung + 1;
                $i < count($texts);
                $i++
            ) {
                $text = trim($texts[$i]);

                if ($text === '') {
                    continue;
                }

                if (
                    $text === 'NAMA IBU' ||
                    $text === 'NIK' ||
                    str_contains($text, 'TEMPAT/TANGGAL LAHIR') ||
                    $text === 'PEKERJAAN' ||
                    $text === 'ALAMAT'
                ) {
                    break;
                }

                $namaIbu = $text;
                $confidenceNama = $getScore($i);
                break;
            }

            $save(
                'nama_ibu',
                $namaIbu,
                $confidenceNama
            );

            // Batas pencarian NIK sebelum bagian penolong kelahiran
            $penolongPos = $findSection(
                'YANG LAHIR DENGAN PENOLONG',
                $anakKandung
            );

            $batasNik = $penolongPos ?? count($texts);

            // Cari NIK ibu berupa 16 digit
            for (
                $i = $anakKandung + 1;
                $i < $batasNik;
                $i++
            ) {
                $candidate = trim($texts[$i]);

                if (preg_match('/^[0-9]{16}$/', $candidate)) {

                    $save(
                        'nik_ibu',
                        $candidate,
                        $getScore($i)
                    );

                    break;
                }
            }
        }


      
    }
}
