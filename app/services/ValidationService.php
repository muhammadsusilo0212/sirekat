<?php
namespace App\Services;

use App\Services\LevenshteinService;
use App\Services\SuratKelahiranValidationService;
use App\Services\KartuKeluargaValidationService;
class ValidationService
{

    /**
     * Validasi Dokumen persyaratan
     */
    public static function validate($pengajuan)
    {
              
            $hasilExtraction = [];
            $confidenceExtraction = [];

            foreach ($pengajuan->dokumen as $dokumen) {

                /*
                |--------------------------------------------------------------------------
                | FILTER JENIS DOKUMEN
                |--------------------------------------------------------------------------
                |
                | Fungsi ini khusus untuk validasi Surat Pengantar.
                | Dalam satu pengajuan terdapat beberapa dokumen seperti
                | Surat Pengantar dan KK.
                |
                | Karena itu hanya dokumen Surat Pengantar yang boleh
                | digunakan dalam validasi ini.
                |
                */

                if (
                        strtoupper(trim($dokumen->jenis_dokumen ?? ''))
                        !== 'SURAT_PENGANTAR_UPT'
                    ) {
                        continue;
                    }
                /*
                |--------------------------------------------------------------------------
                | AMBIL HASIL OCR TERBARU
                |--------------------------------------------------------------------------
                */

                $hasilOcr = $dokumen->hasilOcr()
                ->latest()
                ->first();

                if (!$hasilOcr) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL HASIL EXTRACTION
                |--------------------------------------------------------------------------
                */

                foreach ($hasilOcr->extraction as $item) {

                    // Hasil pembacaan OCR
                    $hasilExtraction[$item->field_name] =
                        $item->field_value;

                    // Tingkat keyakinan OCR
                    $confidenceExtraction[$item->field_name] =
                        $item->confidence ?? 0;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Mapping Validasi Data Identitas
            |--------------------------------------------------------------------------
            |
            | Data identitas digunakan untuk memvalidasi identitas anak
            | dan orang tua berdasarkan Surat Pengantar.
            |
            */

            $mappingIdentitas = [

                'Nama Bayi' => [
                    'pengajuan' => 'nama',
                    'ocr' => 'nama_bayi',
                ],

                'NIK Bayi' => [
                    'pengajuan' => 'nik',
                    'ocr' => 'nik_bayi',
                ],

                'Jenis Kelamin' => [
                    'pengajuan' => 'jenis_kelamin',
                    'ocr' => 'jenis_kelamin',
                ],

                'Tempat / Tanggal Lahir' => [
                    'pengajuan' => 'tempat_tanggal_lahir',
                    'ocr' => 'tempat_tgl_lahir',
                ],

                'Anak Ke' => [
                    'pengajuan' => 'anak_ke',
                    'ocr' => 'anak_ke',
                ],

                'Nama Ayah' => [
                    'pengajuan' => 'nama_ayah',
                    'ocr' => 'nama_ayah',
                ],

                'NIK Ayah' => [
                    'pengajuan' => 'nik_ayah',
                    'ocr' => 'nik_ayah',
                ],

                'Nama Ibu' => [
                    'pengajuan' => 'nama_ibu',
                    'ocr' => 'nama_ibu',
                ],

                'NIK Ibu' => [
                    'pengajuan' => 'nik_ibu',
                    'ocr' => 'nik_ibu',
                ],

                'Alamat' => [
                    'pengajuan' => 'alamat',
                    'ocr' => 'alamat',
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | Mapping Validasi Data Administrasi
            |--------------------------------------------------------------------------
            |
            | Data administrasi digunakan sebagai dasar penyusunan
            | Draft SK dan pengecekan administrasi Surat Pengantar.
            |
            */

            $mappingAdministrasi = [

                'Nomor Surat UPT' => [
                    'pengajuan' => 'nomor_surat_upt',
                    'ocr' => 'nomor_surat',
                ],

                'Tanggal Surat UPT' => [
                    'pengajuan' => 'tanggal_surat_upt',
                    'ocr' => 'tanggal_surat',
                ],

                'Desa / Kelurahan' => [
                    'pengajuan' => 'desa_kelurahan',
                    'ocr' => 'desa_kelurahan',
                ],

                'Kecamatan' => [
                    'pengajuan' => 'kecamatan',
                    'ocr' => 'kecamatan',
                ],

            ];

            // validasi menggunakan Levenshtein 
            $validasiIdentitas = [];
            $validasiAdministrasi = [];

            /*
            |--------------------------------------------------------------------------
            | Format Data Operator Menyesuaikan Format Dokumen
            |--------------------------------------------------------------------------
            |
            | Menyesuaikan format data operator dengan format dokumen
            | Surat Pengantar sebelum dilakukan validasi.
            |
            */

            $dataOperator = [

                'nama' => $pengajuan->nama,

                'nik' => $pengajuan->nik,

                'jenis_kelamin' => $pengajuan->jenis_kelamin,

                'tempat_tanggal_lahir' =>
                    $pengajuan->tempat_lahir .
                    ', ' .
                    \Carbon\Carbon::parse($pengajuan->tanggal_lahir)
                        ->format('d-m-Y'),

                'anak_ke' => $pengajuan->anak_ke,

                'nama_ayah' => $pengajuan->nama_ayah,

                'nik_ayah' => $pengajuan->nik_ayah,

                'nama_ibu' => $pengajuan->nama_ibu,

                'nik_ibu' => $pengajuan->nik_ibu,

                'alamat' => $pengajuan->alamat,
                /*
                |--------------------------------------------------------------------------
                | Data Administrasi
                |--------------------------------------------------------------------------
                */

                'nomor_surat_upt' => $pengajuan->nomor_surat_upt,

                'tanggal_surat_upt' => \Carbon\Carbon::parse(
                    $pengajuan->tanggal_surat_upt
                )->format('d-m-Y'),

                'desa_kelurahan' => $pengajuan->desa_kelurahan,

                'kecamatan' => $pengajuan->kecamatan,

            ];

            /*
            |--------------------------------------------------------------------------
            | Format Data Operator Menyesuaikan Format Dokumen
            |--------------------------------------------------------------------------
            |
            | Menyesuaikan format data operator dengan format dokumen
            | Surat Pengantar sebelum dilakukan validasi.
            |
            */

            // lakukan validasi identitas
            foreach ($mappingIdentitas as $label => $field) {

                
                /*
                |--------------------------------------------------------------------------
                | Mengambil nilai data operator yang telah diformat yang akan di bandingkan dengan hasil OCR.
                |--------------------------------------------------------------------------
                |
                | Data operator tidak lagi langsung diambil dari tabel pengajuan,
                | tetapi menggunakan array $dataOperator agar formatnya sama
                | dengan dokumen hasil OCR.
                |
                */

                $operator = $dataOperator[$field['pengajuan']] ?? '';
                

                // Ambil nilai hasil OCR
                $ocr = $hasilExtraction[$field['ocr']] ?? '';

                // Hitung similarity menggunakan Levenshtein Distance
                $validasiIdentitas[] = [

                    'label' => $label,

                    'operator' => $operator,

                    'ocr' => $ocr,

                    'similarity' => LevenshteinService::similarity(
                        $operator,
                        $ocr
                    ),
                    'confidence' => $confidenceExtraction[$field['ocr']] ?? 0,

                ];

            }
        
        // validasi data administrasi
            foreach ($mappingAdministrasi as $label => $field) {

                $operator = $dataOperator[$field['pengajuan']] ?? '';

                $ocr = $hasilExtraction[$field['ocr']] ?? '';

                /*
                |--------------------------------------------------------------------------
                | Desa / Kelurahan tidak divalidasi dari Surat Pengantar
                |--------------------------------------------------------------------------
                | Desa / Kelurahan akan divalidasi berdasarkan dokumen KK.
                | Karena itu field ini tidak boleh dianggap gagal apabila
                | tidak ditemukan pada hasil OCR Surat Pengantar.
                */

                if ($label === 'Desa / Kelurahan') {

                    $validasiAdministrasi[] = [

                        'label' => $label,

                        'operator' => $operator,

                        'ocr' => '-',

                        'similarity' => null,

                        'confidence' => null,

                        'skip_validation' => true,

                    ];

                    continue;
                }

                $validasiAdministrasi[] = [

                    'label' => $label,

                    'operator' => $operator,

                    'ocr' => $ocr,

                    'similarity' => LevenshteinService::similarity(
                        $operator,
                        $ocr
                    ),

                    'confidence' => $confidenceExtraction[$field['ocr']] ?? 0,

                ];

            }
        

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA KK
        |--------------------------------------------------------------------------
        |
        | Memanggil service khusus untuk validasi dokumen KK.
        |
        */

        $validasiKk = KartuKeluargaValidationService::validate($pengajuan);


        /*
        |--------------------------------------------------------------------------
        | VALIDASI DOKUMEN KELAHIRAN
        |--------------------------------------------------------------------------
        |
        | Memanggil service khusus untuk memvalidasi dokumen kelahiran.
        | Dokumen yang ditangani:
        | - Surat Kelahiran
        | - SPTJM Kelahiran
        |
        */

        $dokumenKelahiran = $pengajuan->dokumen
            ->first(function ($item) {
                return in_array(
                    strtoupper(trim($item->jenis_dokumen ?? '')),
                    [
                        'SURAT_KELAHIRAN',
                        'SPTJM_KELAHIRAN'
                    ]
                );
            });

        if (
            $dokumenKelahiran &&
            strtoupper(trim($dokumenKelahiran->jenis_dokumen))
                === 'SPTJM_KELAHIRAN'
        ) {
            $validasiKelahiran =
                SptjmKelahiranValidationService::validate($pengajuan);
        } else {
            $validasiKelahiran =
                SuratKelahiranValidationService::validate($pengajuan);
        }


        return [
            'identitas' => $validasiIdentitas,
            'administrasi' => $validasiAdministrasi,
            'kk' => $validasiKk,

            'keputusan_otomatis' => \App\Services\AutomaticValidationDecisionService::evaluate([
                'identitas' => $validasiIdentitas,
                'administrasi' => $validasiAdministrasi,
                'kk' => $validasiKk,
                'kelahiran' => $validasiKelahiran,
            ]),

            'kelahiran' => $validasiKelahiran
        ];
        
    }

}
 
 
 
 
 
 
 
 