<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HasilOcr;

class Dokumen extends Model
{
    protected $table = 'dokumen';

    protected $fillable = [

        'pengajuan_id',

        'jenis_dokumen',

        'file',
        'original_name',
        'file_size',
        'mime_type',

        'hasil_ocr',
        'status_ocr',
        'ocr_processed_at',

        'uploaded_by'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Relasi ke Pengajuan
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    // User upload
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    /**
     * Hasil OCR
     */
    

    public function hasilOcr()
    {
        // Relasi ke Hasil OCR, satu dokumen bisa memiliki banyak hasil OCR (riwayat)
        return $this->hasMany(HasilOcr::class)
                    ->latest();
    }
}