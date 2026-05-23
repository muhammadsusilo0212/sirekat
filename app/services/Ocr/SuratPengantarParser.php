<?php

namespace App\Services\Ocr;

use App\Models\HasilExtraction;

class SuratPengantarParser

{

    public static function process($ocr, $text)
    {
        // NORMALIZE OCR TEXT
        $text = self::normalize($text);

        // EXTRACTION
        self::extractNomorSurat($ocr, $text);

        self::extractTanggalSurat($ocr, $text);

        self::extractNamaBayi($ocr, $text);

        self::extractNikBayi($ocr, $text);

        self::extractJenisKelamin($ocr, $text);

        self::extractTempatLahir($ocr, $text);

        self::extractTanggalLahir($ocr, $text);

        self::extractAnakKe($ocr, $text);

        self::extractNamaAyah($ocr, $text);

        self::extractNikAyah($ocr, $text);

        self::extractNamaIbu($ocr, $text);

        self::extractNikIbu($ocr, $text);

        self::extractAlamat($ocr, $text);

         self::extractKecamatanUpt($ocr, $text);

        self::extractStatusPerkawinan($ocr, $text);

       
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZE OCR TEXT
    |--------------------------------------------------------------------------
    */

    private static function normalize($text)
    {
        $text = strtoupper($text);

        // rapikan spasi
        $text = preg_replace('/[ \t]+/', ' ', $text);

        // normalisasi simbol OCR
        $text = str_replace([
            'NIK ;',
            'NIK .',
            'NIK ,',
            'NIK ; ',
        ], 'NIK:', $text);

        return trim($text);
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE EXTRACTION
    |--------------------------------------------------------------------------
    */

    private static function saveExtraction(
        $ocr,
        $field,
        $value,
        $confidence = 90
    ) {

        if (empty($value)) {
            return;
        }

        $field = trim(strtolower($field));
        
        HasilExtraction::where(
            'hasil_ocr_id',
            $ocr->id
        )
        ->where(
            'field_name',
            $field
        )
        ->delete();
        HasilExtraction::create([

            'hasil_ocr_id' => $ocr->id,

            'field_name' => $field,

            'field_value' => trim($value),

            'confidence' => $confidence,

            'is_valid' => true

        ]);
    }

   /*
|--------------------------------------------------------------------------
| NOMOR SURAT
|--------------------------------------------------------------------------
*/

private static function extractNomorSurat($ocr, $text)
{
    preg_match(

        '/470\/DKPS\-UPT\/TM\/\d{4}\/\d+/i',

        $text,

        $match

    );

    $value = $match[0] ?? null;

    self::saveExtraction(

        $ocr,
        'nomor_surat',
        $value,
        $value ? 95 : 0

    );
}
   /*
|--------------------------------------------------------------------------
| TANGGAL SURAT
|--------------------------------------------------------------------------
*/

private static function extractTanggalSurat($ocr, $text)
{
    preg_match(

        '/TALANG\s+MUANDAU[\s\.,]*([A-Z0-9]{2}\s*[-\/]\s*\d{2}\s*[-\/]\s*\d{4})/i',

        $text,

        $match

    );

    $value = $match[1] ?? null;

    if ($value) {

        $value = str_replace('OT', '07', $value);
        $value = str_replace('O7', '07', $value);
    }

    self::saveExtraction(

        $ocr,

        'tanggal_surat',

        $value,

        85

    );
}

    /*
|--------------------------------------------------------------------------
| NAMA BAYI
|--------------------------------------------------------------------------
*/

private static function extractNamaBayi($ocr, $text)
{
    preg_match(

        '/NAMA\s*[:\-]?\s*([A-Z\s\.]+)/i',

        $text,

        $match

    );

    $value = $match[1] ?? null;

    if ($value) {

        $value = trim($value);

        // buang NIK jika ikut terbaca
        $value = preg_replace(
            '/\s+NIK.*$/i',
            '',
            $value
        );
    }

    self::saveExtraction(

        $ocr,

        'nama_bayi',

        $value,

        90

    );
}
    /*
    |--------------------------------------------------------------------------
    | JENIS KELAMIN
    |--------------------------------------------------------------------------
    */

    private static function extractJenisKelamin($ocr, $text)
    {
        preg_match(

            '/JENIS\s+KELAMIN\s*:?\s*(LAKI-LAKI|PEREMPUAN)/i',

            $text,

            $match

        );

        $value = $match[1] ?? null;

        self::saveExtraction(

            $ocr,

            'jenis_kelamin',

            $value,

            90

        );
    }

   private static function extractTempatLahir($ocr, $text)
{
    preg_match(

        '/TEMPAT\/TG[L|I]\s+LAHIR\s*([A-Z\s\.]+?),/i',

        $text,

        $match

    );

    $value = $match[1] ?? null;

    if ($value) {
        $value = trim($value);
    }

    self::saveExtraction(

        $ocr,

        'tempat_lahir',

        $value,

        90

    );
}
    /*
    |--------------------------------------------------------------------------
    | TANGGAL LAHIR
    |--------------------------------------------------------------------------
    */

    private static function extractTanggalLahir($ocr, $text)
    {
        preg_match(

            '/TEMPAT\/TG[L|I]\s+LAHIR.*?(\d{2}[-\/]\d{2}[-\/]\d{4})/i',

            $text,

            $match

        );

        $value = $match[1] ?? null;

        self::saveExtraction(
            $ocr,
            'tanggal_lahir',
            $value,
            90
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ANAK KE
    |--------------------------------------------------------------------------
    */

      private static function extractAnakKe($ocr, $text)
{
    preg_match(

        '/ANAK\s+KE\s*(.*)/i',

        $text,

        $match

    );

    $raw = $match[1] ?? null;

    preg_match_all('/\d+/', $raw, $numbers);

    $value = end($numbers[0]);

    if ($value && $value > 10) {

        $confidence = 40;

    } else {

        $confidence = 85;
    }

    self::saveExtraction(

        $ocr,
        'anak_ke',
        $value,
        $confidence

    );
}

    /*
    |--------------------------------------------------------------------------
    | NAMA AYAH
    |--------------------------------------------------------------------------
    */

    private static function extractNamaAyah($ocr, $text)
    {
        preg_match(

            '/NAMA\s+AYAH\s*[:\-]?\s*([A-Z\s\.]+)/i',

            $text,

            $match

        );

        $value = $match[1] ?? null;

        if ($value) {

            $value = trim($value);

            // buang NIK jika ikut terbaca
            $value = preg_replace(
                '/\s+NIK.*$/i',
                '',
                $value
            );
        }

        self::saveExtraction(

            $ocr,

            'nama_ayah',

            $value,

            90

        );
    }

    /*
    |--------------------------------------------------------------------------
    | NAMA IBU
    |--------------------------------------------------------------------------
    */

    private static function extractNamaIbu($ocr, $text)
    {
        preg_match(

            '/NAMA\s+IBU\s*[:\-]?\s*([A-Z\s\.]+)/i',

            $text,

            $match

        );

        $value = $match[1] ?? null;

        if ($value) {

            $value = trim($value);

            $value = preg_replace(
                '/\s+NIK.*$/i',
                '',
                $value
            );
        }

        self::saveExtraction(

            $ocr,

            'nama_ibu',

            $value,

            90

        );
    }

    

    /*
    |--------------------------------------------------------------------------
    | ALAMAT
    |--------------------------------------------------------------------------
    */

    private static function extractAlamat($ocr, $text)
    {
        preg_match(

            '/ALAMAT\s*[:\-]?\s*([^\n\r]+)/i',

            $text,

            $match

        );

        $value = $match[1] ?? null;

        if ($value) {
            $value = trim($value);
        }

        self::saveExtraction(

            $ocr,

            'alamat',

            $value,

            90

        );
    }

        /*
        |--------------------------------------------------------------------------
        | KECAMATAN UPT
        |--------------------------------------------------------------------------
        */

        private static function extractKecamatanUpt($ocr, $text)
        {
            preg_match(

                '/KECAMATAN\s+([A-Z\s]+?)(?:\n|JL\.|RT|RW|TELEPON|$)/',

                $text,

                $match

            );

            $value = $match[1] ?? null;

            self::saveExtraction(

                $ocr,

                'kecamatan_upt',

                trim($value),

                90

            );
        }
        /*
        |--------------------------------------------------------------------------
        | STATUS PERKAWINAN
        |--------------------------------------------------------------------------
        */

        private static function extractStatusPerkawinan($ocr, $text)
        {
            preg_match(
                '/STATUS\s+PERKAWINAN\s*:\s*([^\n\r]+)/i',
                $text,
                $match
            );

            $value = $match[1] ?? null;

            self::saveExtraction(
                $ocr,
                'status_perkawinan',
                $value,
                90
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SEMUA NIK
        |--------------------------------------------------------------------------
        */

       private static function extractNikBayi($ocr, $text)
{
    preg_match(

        '/NIK\s*[:\-3]?\s*(\d{16})/i',

        $text,

        $match

    );

    $value = $match[1] ?? null;

    self::saveExtraction(

        $ocr,
        'nik_bayi',
        $value,
        $value ? 90 : 0

    );
}

private static function extractNikAyah($ocr, $text)
{
    preg_match(

        '/NAMA\s+AYAH.*?NIK\s*[:\-]?\s*(\d{16})/is',

        $text,

        $match

    );

    $value = $match[1] ?? null;

    self::saveExtraction(

        $ocr,
        'nik_ayah',
        $value,
        $value ? 95 : 0

    );
}

        private static function extractNikIbu($ocr, $text)
        {
            preg_match(
                '/NAMA\s+IBU.*?(\d{16})/is',
                $text,
                $match
            );

            $value = $match[1] ?? null;

            self::saveExtraction(
                $ocr,
                'nik_ibu',
                $value,
                95
            );
        }
    }