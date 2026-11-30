<?php

namespace App\Services;

use App\Services\LevenshteinService;

class SuratKelahiranValidationService
{
    /**
     * =========================================================
     * VALIDASI DOKUMEN KELAHIRAN
     * =========================================================
     *
     * Service ini digunakan untuk memvalidasi dokumen kelahiran.
     *
     * Jenis dokumen yang ditangani:
     * 1. SURAT_KELAHIRAN
     * 2. SPTJM_KELAHIRAN
     *
     * Prinsip validasi:
     * - Data operator menjadi data acuan.
     * - OCR digunakan sebagai bukti pembanding.
     * - Hasil OCR dibandingkan menggunakan Levenshtein Similarity.
     * - Confidence menggunakan nilai confidence asli dari OCR.
     */
    public static function validate($pengajuan)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. MENCARI DOKUMEN KELAHIRAN
        |--------------------------------------------------------------------------
        */

        $dokumen = $pengajuan->dokumen
            ->first(function ($item) {

                return in_array(
                    strtoupper(
                        trim($item->jenis_dokumen ?? '')
                    ),
                    [
                        'SURAT_KELAHIRAN'
                    ]
                );

            });

        /*
        |--------------------------------------------------------------------------
        | 2. JIKA DOKUMEN KELAHIRAN TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$dokumen) {
            return self::emptyResult($pengajuan);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. MENGAMBIL HASIL OCR TERBARU
        |--------------------------------------------------------------------------
        */

        $hasilOcr = $dokumen->hasilOcr()
            ->latest()
            ->first();

        if (!$hasilOcr) {
            return self::emptyResult($pengajuan);
        }

        /*
        |--------------------------------------------------------------------------
        | 4. DECODE HASIL OCR
        |--------------------------------------------------------------------------
        |
        | Hasil OCR disimpan dalam database dalam bentuk JSON.
        | JSON diubah menjadi array PHP agar dapat diproses.
        |
        */

        $dataOcr = json_decode(
            $hasilOcr->hasil_text,
            true
        );

        if (!$dataOcr || !is_array($dataOcr)) {
            return self::emptyResult($pengajuan);
        }

        /*
        |--------------------------------------------------------------------------
        | 5. MENYIAPKAN DATA OCR
        |--------------------------------------------------------------------------
        |
        | Setiap baris OCR disimpan bersama confidence-nya.
        |
        | Jika confidence masih 0-1,
        | maka dikonversi menjadi 0-100.
        |
        */

        $lines = [];

        foreach ($dataOcr as $item) {

            $text = trim(
                $item['text']
                ?? $item['TEXT']
                ?? ''
            );

            if ($text === '') {
                continue;
            }

            $score = $item['score']
                ?? $item['SCORE']
                ?? 0;

            $score = (float) $score;

            if ($score <= 1) {
                $score *= 100;
            }

            $lines[] = [
                'text' => $text,
                'score' => round($score, 2)
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 6. VALIDASI TANGGAL LAHIR
        |--------------------------------------------------------------------------
        |
        | Data tanggal lahir dari operator menjadi data acuan.
        | OCR digunakan sebagai data pembanding.
        |
        */

        $hasil = [];

        $hasil['tanggal_lahir'] = self::findTanggalLahir(
            $lines,
            $pengajuan->tanggal_lahir
        );

        /*
        |--------------------------------------------------------------------------
        | 7. VALIDASI TEMPAT LAHIR DAN NAMA ORANG TUA
        |--------------------------------------------------------------------------
        |
        | Data operator menjadi data acuan.
        | OCR digunakan sebagai data pembanding.
        |
        | Karena format Surat Kelahiran dapat berbeda-beda,
        | validasi dilakukan langsung terhadap hasil OCR
        | tanpa membuat parser khusus Surat Kelahiran.
        |
        */

        $hasil['tempat_lahir'] = self::findTempatLahir(
            $lines,
            $pengajuan->tempat_lahir
        );

        $hasil['nama_ibu'] = self::findNama(
            $lines,
            $pengajuan->nama_ibu
        );

        $hasil['nama_ayah'] = self::findNama(
            $lines,
            $pengajuan->nama_ayah
        );

        /*
        |--------------------------------------------------------------------------
        | 8. MENGEMBALIKAN HASIL VALIDASI
        |--------------------------------------------------------------------------
        */

        return $hasil;
    }


    /*
    |--------------------------------------------------------------------------
    | 9. MENCARI TANGGAL LAHIR DARI OCR
    |--------------------------------------------------------------------------
    |
    | OCR dapat membaca tanggal dalam beberapa bentuk:
    |
    | - 15-06-2026
    | - 15/06/2026
    | - 15.06.2026
    | - 15 JUNI 2026
    |
    | Tanggal OCR dinormalisasi menjadi d-m-Y
    | sebelum dibandingkan dengan data operator.
    |
    */

            private static function findTanggalLahir(
            $lines,
            $operatorValue
        ) {
            $operatorValue = trim(
                (string) $operatorValue
            );

            if ($operatorValue === '') {
                return [
                    'operator' => '',
                    'ocr' => '',
                    'similarity' => 0,
                    'confidence' => 0,
                    'found' => false
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | FORMAT TANGGAL OPERATOR
            |--------------------------------------------------------------------------
            */

            $tanggalOperator = $operatorValue;

            if (
                preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/',
                    $operatorValue
                )
            ) {
                $tanggalOperator = date(
                    'd-m-Y',
                    strtotime($operatorValue)
                );
            }

            /*
            |--------------------------------------------------------------------------
            | DAFTAR BULAN INDONESIA
            |--------------------------------------------------------------------------
            */

            $bulan = [
                'JANUARI' => '01',
                'FEBRUARI' => '02',
                'MARET' => '03',
                'APRIL' => '04',
                'MEI' => '05',
                'JUNI' => '06',
                'JULI' => '07',
                'AGUSTUS' => '08',
                'SEPTEMBER' => '09',
                'OKTOBER' => '10',
                'NOVEMBER' => '11',
                'DESEMBER' => '12'
            ];

            $bestMatch = null;

            /*
            |--------------------------------------------------------------------------
            | CARI TANGGAL PADA SETIAP BARIS OCR
            |--------------------------------------------------------------------------
            */

            foreach ($lines as $index => $line) {

                $ocrText = trim(
                    (string) ($line['text'] ?? '')
                );

                if ($ocrText === '') {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 1. FORMAT TANGGAL ANGKA DALAM SATU BARIS
                |--------------------------------------------------------------------------
                */

                if (
                    preg_match(
                        '/\b\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{2,4}\b/',
                        $ocrText,
                        $matches
                    )
                ) {

                    $tanggalOcr = preg_replace(
                        '/[-\/\.]/',
                        '-',
                        $matches[0]
                    );

                    $similarity = LevenshteinService::similarity(
                        $tanggalOperator,
                        $tanggalOcr
                    );

                    if (
                        $bestMatch === null ||
                        $similarity > $bestMatch['similarity']
                    ) {

                        $bestMatch = [
                            'ocr' => $tanggalOcr,
                            'similarity' => round(
                                $similarity,
                                2
                            ),
                            'confidence' => $line['score']
                        ];
                    }

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 2. FORMAT TANGGAL LENGKAP DALAM SATU BARIS
                |--------------------------------------------------------------------------
                |
                | Contoh:
                | 15 JUNI 2026
                |
                */

                if (
                    preg_match(
                        '/\b(\d{1,2})\s+(JANUARI|FEBRUARI|MARET|APRIL|MEI|JUNI|JULI|AGUSTUS|SEPTEMBER|OKTOBER|NOVEMBER|DESEMBER)\s+(\d{4})\b/i',
                        strtoupper($ocrText),
                        $matches
                    )
                ) {

                    $hari = str_pad(
                        $matches[1],
                        2,
                        '0',
                        STR_PAD_LEFT
                    );

                    $namaBulan = strtoupper(
                        $matches[2]
                    );

                    $tahun = $matches[3];

                    $tanggalOcr =
                        $hari
                        . '-'
                        . $bulan[$namaBulan]
                        . '-'
                        . $tahun;

                    $similarity = LevenshteinService::similarity(
                        $tanggalOperator,
                        $tanggalOcr
                    );

                    if (
                        $bestMatch === null ||
                        $similarity > $bestMatch['similarity']
                    ) {

                        $bestMatch = [
                            'ocr' =>
                                $matches[1]
                                . ' '
                                . $namaBulan
                                . ' '
                                . $tahun,

                            'similarity' => round(
                                $similarity,
                                2
                            ),

                            'confidence' => $line['score']
                        ];
                    }

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | 3. TANGGAL TERPECAH MENJADI BEBERAPA BARIS
                |--------------------------------------------------------------------------
                |
                | Contoh OCR:
                |
                | 22
                | JUNI
                | Bengkalis,
                | 2026
                |
                | Yang digunakan:
                |
                | 22 + JUNI + 2026
                |
                */

                if (
                    !preg_match(
                        '/^\d{1,2}$/',
                        $ocrText
                    )
                ) {
                    continue;
                }

                $hari = str_pad(
                    $ocrText,
                    2,
                    '0',
                    STR_PAD_LEFT
                );

                $bulanOcr = null;
                $tahunOcr = null;

                $scoresTanggal = [
                    $line['score']
                ];

                $tanggalFragments = [
                    $ocrText
                ];

                /*
                |--------------------------------------------------------------------------
                | CARI BULAN DAN TAHUN SETELAH ANGKA HARI
                |--------------------------------------------------------------------------
                */

                for (
                    $nextIndex = $index + 1;
                    $nextIndex < count($lines)
                    && $nextIndex <= $index + 5;
                    $nextIndex++
                ) {

                    $nextText = trim(
                        (string) (
                            $lines[$nextIndex]['text']
                            ?? ''
                        )
                    );

                    if ($nextText === '') {
                        continue;
                    }

                    $nextUpper = strtoupper(
                        $nextText
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | CARI BULAN
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $bulanOcr === null &&
                        preg_match(
                            '/\b(JANUARI|FEBRUARI|MARET|APRIL|MEI|JUNI|JULI|AGUSTUS|SEPTEMBER|OKTOBER|NOVEMBER|DESEMBER)\b/',
                            $nextUpper,
                            $monthMatch
                        )
                    ) {

                        $bulanOcr = $monthMatch[1];

                        $scoresTanggal[] =
                            $lines[$nextIndex]['score'];

                        $tanggalFragments[] =
                            $bulanOcr;

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CARI TAHUN 4 DIGIT
                    |--------------------------------------------------------------------------
                    |
                    | Contoh:
                    | "... 202..." → TIDAK dianggap tahun
                    |
                    | "2026" → dianggap tahun
                    |
                    */

                    if (
                        $tahunOcr === null &&
                        preg_match(
                            '/\b(19\d{2}|20\d{2})\b/',
                            $nextText,
                            $yearMatch
                        )
                    ) {

                        $tahunOcr = $yearMatch[1];

                        $scoresTanggal[] =
                            $lines[$nextIndex]['score'];

                        $tanggalFragments[] =
                            $tahunOcr;

                        /*
                        |--------------------------------------------------------------------------
                        | Jika hari + bulan + tahun sudah lengkap,
                        | hentikan pencarian.
                        |--------------------------------------------------------------------------
                        */

                        if ($bulanOcr !== null) {
                            break;
                        }
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | JIKA HARI + BULAN + TAHUN DITEMUKAN
                |--------------------------------------------------------------------------
                */

                if (
                    $bulanOcr !== null &&
                    $tahunOcr !== null
                ) {

                    $tanggalOcr =
                        $hari
                        . '-'
                        . $bulan[$bulanOcr]
                        . '-'
                        . $tahunOcr;

                    /*
                    |--------------------------------------------------------------------------
                    | HITUNG SIMILARITY
                    |--------------------------------------------------------------------------
                    */

                    $similarity = LevenshteinService::similarity(
                        $tanggalOperator,
                        $tanggalOcr
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | HITUNG CONFIDENCE GABUNGAN
                    |--------------------------------------------------------------------------
                    |
                    | Contoh:
                    |
                    | 22     = 99.87%
                    | JUNI   = 98.77%
                    | 2026   = 99.21%
                    |
                    | Confidence = rata-rata ketiganya.
                    |
                    */

                    $confidence = round(
                        array_sum(
                            $scoresTanggal
                        )
                        /
                        count(
                            $scoresTanggal
                        ),
                        2
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | SIMPAN KANDIDAT TERBAIK
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $bestMatch === null ||
                        $similarity > $bestMatch['similarity']
                    ) {

                        $bestMatch = [
                            'ocr' => $tanggalOcr,

                            'similarity' => round(
                                $similarity,
                                2
                            ),

                            'confidence' => $confidence
                        ];
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | JIKA TANGGAL TIDAK DITEMUKAN
            |--------------------------------------------------------------------------
            */

            if ($bestMatch === null) {

                return [
                    'operator' => $tanggalOperator,
                    'ocr' => '',
                    'similarity' => 0,
                    'confidence' => 0,
                    'found' => false
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | HASIL
            |--------------------------------------------------------------------------
            */

            return [
                'operator' => $tanggalOperator,
                'ocr' => $bestMatch['ocr'],
                'similarity' => $bestMatch['similarity'],
                'confidence' => $bestMatch['confidence'],
                'found' => true
            ];
        }

    /*
    |--------------------------------------------------------------------------
    | 10. MENCARI TEMPAT LAHIR
    |--------------------------------------------------------------------------
    |
    | Tempat lahir tidak dicari ke seluruh baris OCR secara bebas
    | karena dokumen kelahiran memiliki banyak informasi lokasi.
    |
    | Sistem terlebih dahulu mencari nilai tempat lahir dari operator
    | di dalam baris OCR.
    |
    | Contoh:
    |
    | Operator:
    | KABUPATEN BENGKALIS
    |
    | OCR:
    | Jl. ... Kecamatan Bathin Solapan Kabupaten Bengkalis
    |
    | Jika nilai operator ditemukan di dalam OCR,
    | maka dianggap sebagai kecocokan.
    |
    */

    private static function findTempatLahir(
        $lines,
        $operatorValue
    ) {
        $operatorValue = trim(
            (string) $operatorValue
        );

        if ($operatorValue === '') {
            return [
                'operator' => '',
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        $operatorNormal = strtoupper(
            preg_replace(
                '/\s+/',
                ' ',
                $operatorValue
            )
        );

        $bestMatch = null;

        foreach ($lines as $line) {

            $ocrText = trim(
                (string) ($line['text'] ?? '')
            );

            if ($ocrText === '') {
                continue;
            }

            $ocrNormal = strtoupper(
                preg_replace(
                    '/\s+/',
                    ' ',
                    $ocrText
                )
            );

            /*
            |--------------------------------------------------------------------------
            | 1. CARI KECOCOKAN LANGSUNG
            |--------------------------------------------------------------------------
            |
            | Contoh:
            |
            | Operator:
            | KABUPATEN BENGKALIS
            |
            | OCR:
            | ... Kecamatan Bathin Solapan Kabupaten Bengkalis
            |
            */

            if (
                strpos(
                    $ocrNormal,
                    $operatorNormal
                ) !== false
            ) {

                $similarity = LevenshteinService::similarity(
                    $operatorNormal,
                    $operatorNormal
                );

                $bestMatch = [
                    'ocr' => $operatorValue,
                    'similarity' => round(
                        $similarity,
                        2
                    ),
                    'confidence' => $line['score']
                ];

                /*
                |--------------------------------------------------------------------------
                | Jika sudah ditemukan kecocokan langsung 100%,
                | pencarian dihentikan.
                |--------------------------------------------------------------------------
                */

                break;
            }

            /*
            |--------------------------------------------------------------------------
            | 2. JIKA BELUM DITEMUKAN, CARI BARIS LOKASI
            |--------------------------------------------------------------------------
            */

            $isLocationLine =
                strpos($ocrNormal, 'KABUPATEN') !== false
                || strpos($ocrNormal, 'KOTA') !== false
                || strpos($ocrNormal, 'KECAMATAN') !== false
                || strpos($ocrNormal, 'TEMPAT LAHIR') !== false
                || strpos($ocrNormal, 'LAHIR DI') !== false;

            if (!$isLocationLine) {
                continue;
            }

            $similarity = LevenshteinService::similarity(
                $operatorNormal,
                $ocrNormal
            );

            if (
                $bestMatch === null ||
                $similarity > $bestMatch['similarity']
            ) {
                $bestMatch = [
                    'ocr' => $ocrText,
                    'similarity' => round(
                        $similarity,
                        2
                    ),
                    'confidence' => $line['score']
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 3. JIKA TEMPAT LAHIR TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if ($bestMatch === null) {
            return [
                'operator' => $operatorValue,
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 4. HASIL TEMPAT LAHIR
        |--------------------------------------------------------------------------
        */

        return [
            'operator' => $operatorValue,
            'ocr' => $bestMatch['ocr'],
            'similarity' => $bestMatch['similarity'],
            'confidence' => $bestMatch['confidence'],
            'found' => true
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 11. MENCARI NAMA IBU DAN NAMA AYAH
    |--------------------------------------------------------------------------
    |
    | Fungsi ini mencari teks OCR yang paling mirip
    | dengan data operator.
    |
    */

            private static function findNama(
        $lines,
        $operatorValue
    ) {
        $operatorValue = trim(
            (string) $operatorValue
        );

        if ($operatorValue === '') {
            return [
                'operator' => '',
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI NAMA
        |--------------------------------------------------------------------------
        */

        $normalizeNama = function ($value) {

            $value = strtoupper(
                trim((string) $value)
            );

            // Hilangkan tanda ":" di awal
            $value = preg_replace(
                '/^:\s*/',
                '',
                $value
            );

            // Rapikan spasi
            $value = preg_replace(
                '/\s+/',
                ' ',
                $value
            );

            return trim($value);
        };

        $operatorNormal = $normalizeNama(
            $operatorValue
        );

        $bestMatch = null;

        foreach ($lines as $index => $line) {

            $ocrValue = trim(
                (string) ($line['text'] ?? '')
            );

            if ($ocrValue === '') {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL BAGIAN SETELAH ":" JIKA ADA
            |--------------------------------------------------------------------------
            */

            if (strpos($ocrValue, ':') !== false) {

                $parts = explode(
                    ':',
                    $ocrValue,
                    2
                );

                $candidateOriginal = trim(
                    $parts[1]
                );

            } else {

                $candidateOriginal = trim(
                    $ocrValue
                );
            }

            if ($candidateOriginal === '') {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN CONFIDENCE BARIS AWAL
            |--------------------------------------------------------------------------
            |
            | Jika hanya satu baris yang menjadi kandidat,
            | maka confidence menggunakan confidence baris tersebut.
            |
            | Jika nanti digabung dengan baris berikutnya,
            | confidence baris berikutnya akan ditambahkan ke $scores.
            |
            */

            $scores = [
                $line['score']
            ];

            /*
            |--------------------------------------------------------------------------
            | GABUNGKAN DENGAN BARIS BERIKUTNYA
            |--------------------------------------------------------------------------
            |
            | Contoh:
            |
            | :TN. MUHAMMAD
            | HELMI
            |
            | menjadi:
            |
            | TN. MUHAMMAD HELMI
            |
            */

            $nextLine = $lines[$index + 1]['text'] ?? '';

            if ($nextLine !== '') {

                $nextLine = trim(
                    (string) $nextLine
                );

                $nextNormal = strtoupper(
                    $nextLine
                );

                $isNameContinuation =
                    preg_match(
                        '/^[A-Z][A-Z\.\s]+$/',
                        $nextNormal
                    )
                    && !preg_match(
                        '/\b(ALAMAT|PEKERJAAN|UMUR|NAMA|TANGGAL|TEMPAT|KECAMATAN|KABUPATEN|KOTA|DESA|KELURAHAN|PADA|TELAH|BERAT|PANJANG)\b/i',
                        $nextNormal
                    )
                    && !preg_match(
                        '/\d/',
                        $nextNormal
                    );

                if ($isNameContinuation) {

                    // Gabungkan teks OCR
                    $candidateOriginal .= ' ' . $nextLine;

                    // Tambahkan confidence baris yang digabung
                    $scores[] = $lines[$index + 1]['score'];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | NORMALISASI UNTUK COMPARISON
            |--------------------------------------------------------------------------
            */

            $candidateNormal = $normalizeNama(
                $candidateOriginal
            );

            if ($candidateNormal === '') {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | HITUNG SIMILARITY
            |--------------------------------------------------------------------------
            */

            $similarity = LevenshteinService::similarity(
                $operatorNormal,
                $candidateNormal
            );

            /*
            |--------------------------------------------------------------------------
            | HITUNG CONFIDENCE KANDIDAT
            |--------------------------------------------------------------------------
            |
            | Jika hanya satu baris:
            |   confidence = confidence baris tersebut
            |
            | Jika dua atau lebih baris digabung:
            |   confidence = rata-rata confidence semua baris
            |
            */

            $confidence = round(
                array_sum($scores) / count($scores),
                2
            );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN KANDIDAT TERBAIK
            |--------------------------------------------------------------------------
            */

            if (
                $bestMatch === null ||
                $similarity > $bestMatch['similarity']
            ) {

                $bestMatch = [
                    'ocr' => $candidateOriginal,
                    'similarity' => round(
                        $similarity,
                        2
                    ),
                    'confidence' => $confidence
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | JIKA TIDAK ADA KANDIDAT
        |--------------------------------------------------------------------------
        */

        if ($bestMatch === null) {

            return [
                'operator' => $operatorValue,
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | HASIL
        |--------------------------------------------------------------------------
        */

        return [
            'operator' => $operatorValue,
            'ocr' => $bestMatch['ocr'],
            'similarity' => $bestMatch['similarity'],
            'confidence' => $bestMatch['confidence'],
            'found' => true
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 12. HASIL FIELD KOSONG
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk field yang belum tersedia atau
    | tidak ditemukan pada hasil OCR.
    |
    */

    private static function emptyField(
        $operatorValue
    ) {
        return [
            'operator' => $operatorValue ?? '',
            'ocr' => '',
            'similarity' => 0,
            'confidence' => 0,
            'found' => false
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 13. HASIL KOSONG JIKA DOKUMEN BELUM ADA
    |--------------------------------------------------------------------------
    |
    | Digunakan ketika dokumen kelahiran belum tersedia
    | atau hasil OCR belum dapat diproses.
    |
    */

    private static function emptyResult(
        $pengajuan
    ) {
        return [
            'tempat_lahir' => self::emptyField(
                $pengajuan->tempat_lahir
            ),

            'tanggal_lahir' => self::emptyField(
                $pengajuan->tanggal_lahir
            ),

            'nama_ibu' => self::emptyField(
                $pengajuan->nama_ibu
            ),

            'nama_ayah' => self::emptyField(
                $pengajuan->nama_ayah
            )
        ];
    }
}