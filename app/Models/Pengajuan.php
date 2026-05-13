<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Dokumen;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Notification;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = [

        'nomor_pengajuan',
        'nomor_rekomendasi',

        'nomor_surat_upt',
        'tanggal_surat_upt',

        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'anak_ke',

        'nama_ayah',
        'nik_ayah',

        'nama_ibu',
        'nik_ibu',

        'alamat',
        'desa_kelurahan',
        'kecamatan',

        'status',
        'hasil_verifikasi',

        'catatan_penolakan',

        'file_tte',
        'tanggal_tte',

        'created_by',
        'updated_by',
        'ditolak_by',
        'uploaded_tte_by'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Dokumen
    public function dokumen()
    {
        return $this->hasMany(Dokumen::class);
    }

    // Activity Logs
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Creator
    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // Updater
    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    // Penolak
    public function penolak()
    {
        return $this->belongsTo(
            User::class,
            'ditolak_by'
        );
    }

    // Upload TTE
    public function uploaderTte()
    {
        return $this->belongsTo(
            User::class,
            'uploaded_tte_by'
        );
    }
}