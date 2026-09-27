<?php

namespace App\Services;

use App\Services\LevenshteinService;

class KartuKeluargaValidationService
{
    /**
     * Validasi data berdasarkan dokumen KK.
     */
    public static function validate($pengajuan)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL DOKUMEN KK
        |--------------------------------------------------------------------------
        |
        | Dalam satu pengajuan terdapat beberapa dokumen.
        | Di sini kita hanya mengambil dokumen yang jenisnya KK.
        |
        */

        $dokumenKk = null;

        foreach ($pengajuan->dokumen as $dokumen) {

            $jenisDokumen = strtolower(
                str_replace(
                    ['_', '-'],
                    ' ',
                    trim($dokumen->jenis_dokumen ?? '')
                )
            );

            if (
                str_contains($jenisDokumen, 'kartu') &&
                str_contains($jenisDokumen, 'keluarga')
            ) {
                $dokumenKk = $dokumen;
                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | JIKA DOKUMEN KK TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$dokumenKk) {
            return [];
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL HASIL OCR TERBARU
        |--------------------------------------------------------------------------
        */

        $hasilOcr = $dokumenKk->hasilOcr->first();

        if (!$hasilOcr) {
            return [];
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL HASIL EXTRACTION KK
        |--------------------------------------------------------------------------
        */

        $extractions = $hasilOcr->extraction;

        return [
            'dokumen' => $dokumenKk,
            'hasil_ocr' => $hasilOcr,
            'extractions' => $extractions,
        ];
    }
}