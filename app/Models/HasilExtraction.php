<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilExtraction extends Model
{
    protected $table = 'hasil_extraction';
    // modal untuk menyimpan data field hasil ekstraksi dari OCR, seperti nama, nik, dll
    protected $fillable = [

        'hasil_ocr_id',

        'field_name',

        'field_value',

        'confidence',

        'is_valid',

        'catatan'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function hasilOcr()
    {
        return $this->belongsTo(HasilOcr::class);
    }
}