<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HasilExtraction;
class HasilOcr extends Model
{
    protected $table = 'hasil_ocr';

    protected $fillable = [

        'dokumen_id',
        'hasil_text',
        'confidence',
        'is_valid',
        'catatan',
        'status',
        'processed_at',
        'processed_by'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class);
    }

    public function processor()
    {
        return $this->belongsTo(
            User::class,
            'processed_by'
        );
    }
    /*
    | Relasi hasil extraction dari OCR.
    |
    */

    public function extraction()
    {
        return $this->hasMany(HasilExtraction::class);
    }
}