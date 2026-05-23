<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KkAnggota extends Model
{
    protected $table = 'kk_anggota';

    protected $fillable = [

        'hasil_ocr_id',

        'nama',

        'nik',

        'jenis_kelamin',

        'tempat_lahir',

        'tanggal_lahir',

        'agama',

        'pendidikan',

        'pekerjaan',

        'status_perkawinan',

        'status_hubungan',

        'ayah',

        'ibu',

        'confidence',

        'is_valid',

        'catatan'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI OCR
    |--------------------------------------------------------------------------
    */

    public function hasilOcr()
    {
        return $this->belongsTo(HasilOcr::class);
    }
}