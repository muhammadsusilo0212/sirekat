<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {

            $table->id();

            // Nomor
            $table->string('nomor_pengajuan')->nullable();
            $table->string('nomor_rekomendasi')->nullable();

            // Surat UPT
            $table->string('nomor_surat_upt');
            $table->date('tanggal_surat_upt');

            // Data Anak
            $table->string('nik');
            $table->string('nama');
            $table->enum('jenis_kelamin', [
                'LAKI-LAKI',
                'PEREMPUAN'
            ]);

            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');

            $table->integer('anak_ke');

            // Data Ayah
            $table->string('nama_ayah');
            $table->string('nik_ayah');

            // Data Ibu
            $table->string('nama_ibu');
            $table->string('nik_ibu');

            // Alamat
            $table->text('alamat');

            $table->string('desa_kelurahan');
            $table->string('kecamatan');

            // Status Workflow
            $table->enum('status', [

                'DRAFT',
                'DIAJUKAN',
                'DIPROSES_SISTEM',
                'DIPROSES_DINAS',
                'DITOLAK',
                'DISETUJUI',
                'PROSES_TTE',
                'SELESAI_TTE'

            ])->default('DRAFT');

            // Hasil Verifikasi
            $table->text('hasil_verifikasi')->nullable();

            // Catatan Penolakan
            $table->text('catatan_penolakan')->nullable();

            // File TTE
            $table->string('file_tte')->nullable();

            $table->timestamp('tanggal_tte')->nullable();

            // User Tracking
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('updated_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('ditolak_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->foreignId('uploaded_tte_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Timestamp Laravel
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};