<?php

namespace App\Services;

use App\Services\LevenshteinService;

class SptjmKelahiranValidationService
{
    /**
     * Validasi khusus dokumen SPTJM Kelahiran F-2.03.
     *
     * Data operator menjadi acuan.
     * HasilExtraction menjadi data pembanding.
     */
    public static function validate($pengajuan)
    {
        // 1. Cari dokumen SPTJM
        $dokumen = $pengajuan->dokumen
            ->first(function ($item) {
                return strtoupper(
                    trim($item->jenis_dokumen ?? '')
                ) === 'SPTJM_KELAHIRAN';
            });

        if (!$dokumen) {
            return self::emptyResult($pengajuan);
        }

        // 2. Ambil hasil OCR terbaru
        $hasilOcr = $dokumen->hasilOcr()
            ->latest()
            ->first();

        if (!$hasilOcr) {
            return self::emptyResult($pengajuan);
        }

        // 3. Ambil hasil extraction
        $hasilExtraction = [];

        foreach ($hasilOcr->extraction as $item) {
            $hasilExtraction[$item->field_name] = [
                'value' => $item->field_value,
                'confidence' => $item->confidence ?? 0
            ];
        }

        // 4. Siapkan data operator
        $dataOperator = [
            'nama_bayi' => $pengajuan->nama,
            'tempat_lahir' => $pengajuan->tempat_lahir,
            'tanggal_lahir' => $pengajuan->tanggal_lahir,
            'nama_ibu' => $pengajuan->nama_ibu,
            'nik_ibu' => $pengajuan->nik_ibu
        ];

        // 5. Mapping field yang akan divalidasi
        $mapping = [
            'nama_bayi' => 'Nama Bayi',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nama_ibu' => 'Nama Ibu',
            'nik_ibu' => 'NIK Ibu'
        ];

        $hasil = [];

        foreach ($mapping as $field => $label) {

            
            $operator = $dataOperator[$field] ?? '';

            $ocr = $hasilExtraction[$field]['value'] ?? '';

            $confidence = $hasilExtraction[$field]['confidence'] ?? 0;

            // Normalisasi tanggal untuk perbandingan
            $operatorTampil = $operator;
            $ocrTampil = $ocr;

            if ($field === 'tanggal_lahir') {
                $operator = self::normalizeDate($operator);
                $ocr = self::normalizeDate($ocr);
            }

            // Normalisasi teks untuk perbandingan
            $operatorNormal = strtoupper(
                trim((string) $operator)
            );

            $ocrNormal = strtoupper(
                trim((string) $ocr)
            );

            // Hitung similarity
            $similarity = 0;

            if ($operatorNormal !== '' && $ocrNormal !== '') {
                $similarity = LevenshteinService::similarity(
                    $operatorNormal,
                    $ocrNormal
                );
            }

            $hasil[$field] = [
                'label' => $label,

                'operator' => $field === 'tanggal_lahir'
                    ? $operatorNormal
                    : $operatorNormal,

                'ocr' => $field === 'tanggal_lahir'
                    ? $ocrTampil
                    : $ocrNormal,

                'similarity' => round($similarity, 2),
                'confidence' => round((float) $confidence, 2),
                'found' => $ocrNormal !== ''
            ];

        }

        // 6. Nama ayah tidak diperiksa pada SPTJM
        $hasil['nama_ayah'] = [
            'label' => 'Nama Ayah',
            'operator' => '',
            'ocr' => '-',
            'similarity' => null,
            'confidence' => null,
            'found' => false,
            'skip_validation' => true
        ];

        return $hasil;
    }

    
    
    /**
     * Normalisasi tanggal menjadi d-m-Y.
     */
    private static function normalizeDate($value)
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '';
        }

        // Format database: 2022-08-22
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return date('d-m-Y', strtotime($value));
        }

        // Format tanggal Indonesia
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

        if (
            preg_match(
                '/^(\d{1,2})\s+([A-Z]+)\s+(\d{4})$/i',
                strtoupper($value),
                $match
            )
            && isset($bulan[$match[2]])
        ) {
            return str_pad($match[1], 2, '0', STR_PAD_LEFT)
                . '-'
                . $bulan[$match[2]]
                . '-'
                . $match[3];
        }

        return $value;
    }

    /**
     * Hasil kosong jika dokumen atau OCR belum tersedia.
     */
    private static function emptyResult($pengajuan)
    {
        $fields = [
            'nama_bayi' => 'Nama Bayi',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nama_ibu' => 'Nama Ibu',
            'nik_ibu' => 'NIK Ibu'
        ];

        $hasil = [];

        foreach ($fields as $field => $label) {
            $hasil[$field] = [
                'label' => $label,
                'operator' => $field === 'nama_bayi'
                    ? ($pengajuan->nama ?? '')
                    : ($pengajuan->{$field} ?? ''),
                'ocr' => '',
                'similarity' => 0,
                'confidence' => 0,
                'found' => false
            ];
        }

        $hasil['nama_ayah'] = [
            'label' => 'Nama Ayah',
            'operator' => '',
            'ocr' => '-',
            'similarity' => null,
            'confidence' => null,
            'found' => false,
            'skip_validation' => true
        ];

        return $hasil;
    }
}
