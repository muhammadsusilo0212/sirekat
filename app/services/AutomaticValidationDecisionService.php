<?php

namespace App\Services;

class AutomaticValidationDecisionService
{
    /**
     * Menentukan keputusan otomatis berdasarkan hasil validasi dokumen.
     *
     * Tidak mengubah proses OCR maupun service validasi yang sudah ada.
     */
    public static function evaluate($hasilValidasi)
    {
        $batasConfidence = config(
            'aturan_verifikasi_dokumen.batas_confidence_ocr',
            95
        );

        $batasSimilarity = config(
            'aturan_verifikasi_dokumen.batas_similarity',
            95
        );

        $batasNik = config(
            'aturan_verifikasi_dokumen.batas_similarity_nik',
            100
        );

        $alasan = [];
        $detail = [];

        $kategoriWajib = [
            'identitas',
            'administrasi',
            'kk',
            'kelahiran'
        ];

        foreach ($kategoriWajib as $kategori) {

            if (
                !isset($hasilValidasi[$kategori]) ||
                !is_array($hasilValidasi[$kategori]) ||
                count($hasilValidasi[$kategori]) === 0
            ) {
                $alasan[] = "Hasil validasi {$kategori} tidak tersedia.";
                continue;
            }

            foreach ($hasilValidasi[$kategori] as $key => $field) {

                if (!is_array($field)) {
                    $alasan[] = "Format hasil validasi {$kategori} tidak sesuai.";
                    continue;
                }

                $label = $field['label']
                    ?? (is_string($key) ? $key : 'Field tidak diketahui');

                /*
                 * Pengecualian yang memang diperbolehkan:
                 *
                 * 1. Desa/Kelurahan pada Surat Pengantar.
                 *    Diperiksa melalui dokumen KK.
                 *
                 * 2. Nama Ayah pada SPTJM.
                 *    Diperiksa melalui Surat Pengantar.
                 */
                
                $bolehDilewati = false;

                // 1. Desa/Kelurahan pada Surat Pengantar
                if (
                    $kategori === 'administrasi' &&
                    $label === 'Desa / Kelurahan' &&
                    !empty($field['skip_validation'])
                ) {
                    $bolehDilewati = true;
                }

                // 2. Anak Ke pada KK
                if (
                    $kategori === 'kk' &&
                    $key === 'anak_ke'
                ) {
                    $bolehDilewati = true;
                }

                // 3. Nama Ayah pada SPTJM Kelahiran
                if (
                    $kategori === 'kelahiran' &&
                    $key === 'nama_ayah' &&
                    !empty($field['skip_validation'])
                ) {
                    $bolehDilewati = true;
                }


                /*
                 * Pengecualian yang tidak dikenal
                 * tidak boleh dianggap lolos otomatis.
                 */

                if (!empty($field['skip_validation'])) {

                    $alasan[] = "{$label} dilewati tanpa pengecualian yang diizinkan.";

                    $detail[] = [
                        'kategori' => $kategori,
                        'field' => $label,
                        'status' => 'perlu_manual'
                    ];

                    continue;
                }

                /*
                 * Periksa keberadaan data operator dan OCR.
                 */

                $operator = trim(
                    (string) ($field['operator'] ?? '')
                );

                $ocr = trim(
                    (string) ($field['ocr'] ?? '')
                );

                if (
                    $operator === '' ||
                    $operator === '-' ||
                    $ocr === '' ||
                    $ocr === '-' ||
                    (
                        array_key_exists('found', $field) &&
                        $field['found'] === false
                    )
                ) {
                    $alasan[] = "{$label} tidak ditemukan atau tidak terbaca.";

                    $detail[] = [
                        'kategori' => $kategori,
                        'field' => $label,
                        'status' => 'perlu_manual'
                    ];

                    continue;
                }

                /*
                 * Tentukan batas similarity.
                 * Semua field NIK wajib 100%.
                 */

                $isNik = stripos($label, 'NIK') !== false
                    || stripos((string) $key, 'nik_') === 0;

                $batasField = $isNik
                    ? $batasNik
                    : $batasSimilarity;

                $similarity = $field['similarity'] ?? null;
                $confidence = $field['confidence'] ?? null;

                /*
                 * Nilai similarity dan confidence
                 * harus tersedia dan memenuhi batas.
                 */

                if (
                    !is_numeric($similarity) ||
                    !is_numeric($confidence)
                ) {
                    $alasan[] = "{$label} belum memiliki nilai similarity atau confidence yang valid.";

                    $detail[] = [
                        'kategori' => $kategori,
                        'field' => $label,
                        'status' => 'perlu_manual'
                    ];

                    continue;
                }

                if ((float) $similarity < $batasField) {

                    $alasan[] = "{$label} memiliki similarity di bawah {$batasField}%.";

                    $detail[] = [
                        'kategori' => $kategori,
                        'field' => $label,
                        'status' => 'perlu_manual'
                    ];

                    continue;
                }

                if ((float) $confidence < $batasConfidence) {

                    $alasan[] = "{$label} memiliki confidence OCR di bawah {$batasConfidence}%.";

                    $detail[] = [
                        'kategori' => $kategori,
                        'field' => $label,
                        'status' => 'perlu_manual'
                    ];

                    continue;
                }

                $detail[] = [
                    'kategori' => $kategori,
                    'field' => $label,
                    'status' => 'lolos'
                ];
            }
        }

        $lolosOtomatis = count($alasan) === 0;

        return [
            'status' => $lolosOtomatis
                ? 'lolos_otomatis'
                : 'perlu_pemeriksaan_manual',

            'lolos_otomatis' => $lolosOtomatis,

            'alasan' => $alasan,

            'detail' => $detail,

            'ambang_batas' => [
                'confidence_ocr' => $batasConfidence,
                'similarity' => $batasSimilarity,
                'similarity_nik' => $batasNik
            ]
        ];
    }
}
