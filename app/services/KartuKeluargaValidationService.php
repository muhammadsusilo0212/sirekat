<?php

namespace App\Services;

use App\Models\HasilExtraction;
use App\Services\LevenshteinService;
class KartuKeluargaValidationService
{
    public static function validate($pengajuan)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Ambil dokumen KK milik pengajuan yang sedang diperiksa
        |--------------------------------------------------------------------------
        */

        $dokumen = $pengajuan->dokumen
            ->first(function ($item) {

                return strtoupper(
                    trim($item->jenis_dokumen)
                ) === 'KK';

            });

        /*
        |--------------------------------------------------------------------------
        | Jika dokumen KK tidak ditemukan
        |--------------------------------------------------------------------------
        */

        if (!$dokumen) {
            return self::emptyResult($pengajuan);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Ambil hasil OCR terbaru dari dokumen KK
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
        | 3. Decode hasil OCR
        |--------------------------------------------------------------------------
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
        | 4. Siapkan data OCR
        |--------------------------------------------------------------------------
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
        | 5. Validasi NIK dan nama anggota keluarga
        |--------------------------------------------------------------------------
        */

        $hasil = [];

        $hasil['nik_bayi'] = self::findNIK(
            $lines,
            $pengajuan->nik
        );

        $hasil['nama_bayi'] = self::findText(
            $lines,
            $pengajuan->nama
        );

        $hasil['nik_ayah'] = self::findNIK(
            $lines,
            $pengajuan->nik_ayah
        );

        $hasil['nama_ayah'] = self::findText(
            $lines,
            $pengajuan->nama_ayah
        );

        /*
        |--------------------------------------------------------------------------
        | TAMBAHAN: LEWATI VALIDASI DATA AYAH JIKA TIDAK TERSEDIA
        |--------------------------------------------------------------------------
        */

        $namaAyahOperator = trim(
            (string) ($pengajuan->nama_ayah ?? '')
        );

        $nikAyahOperator = trim(
            (string) ($pengajuan->nik_ayah ?? '')
        );

        // Nama Ayah kosong atau tanda -
        if ($namaAyahOperator === '' || $namaAyahOperator === '-') {

            $hasil['nama_ayah'] = [
                'operator' => '-',
                'ocr' => '-',
                'similarity' => null,
                'confidence' => null,
                'found' => false,
                'skip_validation' => true
            ];
        }

        // NIK Ayah kosong atau tanda -
        if ($nikAyahOperator === '' || $nikAyahOperator === '-') {

            $hasil['nik_ayah'] = [
                'operator' => '-',
                'ocr' => '-',
                'similarity' => null,
                'confidence' => null,
                'found' => false,
                'skip_validation' => true
            ];
        }

        $hasil['nik_ibu'] = self::findNIK(
            $lines,
            $pengajuan->nik_ibu
        );

        $hasil['nama_ibu'] = self::findText(
            $lines,
            $pengajuan->nama_ibu
        );

        
        
        $hasil['jenis_kelamin'] = self::findText(
            $lines,
            $pengajuan->jenis_kelamin
        );

        $hasil['tempat_lahir'] = self::findTempatLahir(
        $lines,
        $pengajuan->tempat_lahir
        );

        $hasil['tanggal_lahir'] = self::findTanggalLahir(
            $lines,
            $pengajuan->tanggal_lahir
        );

        /*
        |--------------------------------------------------------------------------
        | 6. Validasi data wilayah dan alamat dari extraction KK
        |--------------------------------------------------------------------------
        */

        $hasil['desa_kelurahan'] = self::findExtraction(
            $dokumen,
            'desa_kelurahan',
            $pengajuan->desa_kelurahan
        );

        $hasil['kecamatan'] = self::findExtraction(
            $dokumen,
            'kecamatan',
            $pengajuan->kecamatan
        );

        $hasil['alamat'] = self::findExtraction(
            $dokumen,
            'alamat',
            $pengajuan->alamat
        );

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | Cari NIK dari OCR
    |--------------------------------------------------------------------------
    */

    private static function findNIK($lines, $operatorValue)
    {
        $operatorValue = preg_replace(
            '/\D/',
            '',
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

        $bestMatch = null;

        foreach ($lines as $line) {

            $ocrValue = preg_replace(
                '/\D/',
                '',
                $line['text']
            );

            if (strlen($ocrValue) < 8) {
                continue;
            }

            $similarity = LevenshteinService::similarity(
                $operatorValue,
                $ocrValue
            );

            if (
                $bestMatch === null ||
                $similarity > $bestMatch['similarity']
            ) {
                $bestMatch = [
                    'ocr' => $ocrValue,
                    'similarity' => round($similarity, 2),
                    'confidence' => $line['score']
                ];
            }
        }

        if ($bestMatch === null) {
            return [
                'operator' => $operatorValue,
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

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
    | Cari nama dari OCR
    |--------------------------------------------------------------------------
    */

    private static function findText($lines, $operatorValue)
    {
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

        $bestMatch = null;

        foreach ($lines as $line) {

            $ocrValue = trim(
                $line['text']
            );

            /*
            | Lewati baris yang terlalu pendek.
            */

            if (strlen($ocrValue) < 3) {
                continue;
            }

            /*
            | Nama dibandingkan tanpa mempermasalahkan
            | huruf besar atau kecil.
            */

            $similarity = LevenshteinService::similarity(
                strtoupper($operatorValue),
                strtoupper($ocrValue)
            );

            if (
                $bestMatch === null ||
                $similarity > $bestMatch['similarity']
            ) {
                $bestMatch = [
                    'ocr' => $ocrValue,
                    'similarity' => round($similarity, 2),
                    'confidence' => $line['score']
                ];
            }
        }

        if ($bestMatch === null) {
            return [
                'operator' => $operatorValue,
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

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
        | Cari tempat lahir dari OCR
        |--------------------------------------------------------------------------
        */
        private static function findTempatLahir($lines, $operatorValue)
        {
            return self::findText(
                $lines,
                $operatorValue
            );
        }

        private static function findTanggalLahir($lines, $operatorValue)
        {
            $operatorValue = trim((string) $operatorValue);

            if ($operatorValue === '') {
                return [
                    'operator' => '',
                    'ocr' => '',
                    'similarity' => 0,
                    'confidence' => 0,
                    'found' => false
                ];
            }

            $tanggalTampil = $operatorValue;

            if (
                preg_match('/^\d{4}-\d{2}-\d{2}$/', $operatorValue)
            ) {
                $tanggalTampil = date(
                    'd-m-Y',
                    strtotime($operatorValue)
                );
            }

            $bestMatch = null;

            foreach ($lines as $line) {

                $ocrValue = trim($line['text']);

                if (
                    !preg_match(
                        '/\b\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{2,4}\b/',
                        $ocrValue
                    )
                ) {
                    continue;
                }

                preg_match(
                    '/\b\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{2,4}\b/',
                    $ocrValue,
                    $matches
                );

                $tanggalOcr = $matches[0] ?? '';

                if ($tanggalOcr === '') {
                    continue;
                }

                $similarity = LevenshteinService::similarity(
                    $tanggalTampil,
                    $tanggalOcr
                );

                if (
                    $bestMatch === null ||
                    $similarity > $bestMatch['similarity']
                ) {
                    $bestMatch = [
                        'ocr' => $tanggalOcr,
                        'similarity' => round($similarity, 2),
                        'confidence' => $line['score']
                    ];
                }
            }

            if ($bestMatch === null) {
                return [
                    'operator' => $tanggalTampil,
                    'ocr' => '',
                    'similarity' => 0,
                    'confidence' => 0,
                    'found' => false
                ];
            }

            return [
                'operator' => $tanggalTampil,
                'ocr' => $bestMatch['ocr'],
                'similarity' => $bestMatch['similarity'],
                'confidence' => $bestMatch['confidence'],
                'found' => true
            ];
        }

    /*
    |--------------------------------------------------------------------------
    | Ambil hasil extraction dari KK
    |--------------------------------------------------------------------------
    */

    private static function findExtraction(
        $dokumen,
        $fieldName,
        $operatorValue
    ) {
        $operatorValue = trim(
            (string) $operatorValue
        );

        $hasilExtraction = HasilExtraction::whereHas(
            'hasilOcr',
            function ($query) use ($dokumen) {

                $query->where(
                    'dokumen_id',
                    $dokumen->id
                );
            }
        )
        ->where(
            'field_name',
            $fieldName
        )
        ->latest()
        ->first();

        if (!$hasilExtraction) {
            return [
                'operator' => $operatorValue,
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        $ocrValue = trim(
            (string) $hasilExtraction->field_value
        );

        if ($operatorValue === '' || $ocrValue === '') {
            return [
                'operator' => $operatorValue,
                'ocr' => $ocrValue,
                'similarity' => 0,
                'confidence' => $hasilExtraction->confidence ?? 0,
                'found' => $ocrValue !== ''
            ];
        }

        $similarity = LevenshteinService::similarity(
            strtoupper($operatorValue),
            strtoupper($ocrValue)
        );

        return [
            'operator' => $operatorValue,
            'ocr' => $ocrValue,
            'similarity' => round($similarity, 2),
            'confidence' => round(
                (float) $hasilExtraction->confidence,
                2
            ),
            'found' => true
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Hasil kosong
    |--------------------------------------------------------------------------
    */

    private static function emptyResult($pengajuan)
    {
        return [
            'nik_bayi' => self::emptyField($pengajuan->nik),
            'nama_bayi' => self::emptyField($pengajuan->nama),
            'jenis_kelamin' => self::emptyField($pengajuan->jenis_kelamin),
            'tempat_lahir' => self::emptyField($pengajuan->tempat_lahir ),
            'tanggal_lahir' => self::emptyField($pengajuan->tanggal_lahir),
            'nik_ayah' => self::emptyField($pengajuan->nik_ayah),
            'nama_ayah' => self::emptyField($pengajuan->nama_ayah),
            'nik_ibu' => self::emptyField($pengajuan->nik_ibu),
            'nama_ibu' => self::emptyField($pengajuan->nama_ibu),
            'desa_kelurahan' => self::emptyField(
                $pengajuan->desa_kelurahan
            ),
            'kecamatan' => self::emptyField(
                $pengajuan->kecamatan
            ),
            'alamat' => self::emptyField(
                $pengajuan->alamat
            )
        ];
    }

    private static function emptyField($operatorValue)
    {
        return [
            'operator' => $operatorValue ?? '',
            'ocr' => '',
            'similarity' => 0,
            'confidence' => 0,
            'found' => false
        ];
    }
}