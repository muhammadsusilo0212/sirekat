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
        Schema::create('dokumen', function (Blueprint $table) {

            $table->id();

            // Relasi ke pengajuan
            $table->foreignId('pengajuan_id')
                  ->constrained('pengajuan')
                  ->cascadeOnDelete();

            // Jenis Dokumen
            $table->enum('jenis_dokumen', [

                'SURAT_PENGANTAR_UPT',
                'KK',
                'SURAT_KELAHIRAN',
                'SPTJM_KELAHIRAN',
                'BUKU_NIKAH',
                'SPTJM_PERKAWINAN'

            ]);

            // File Upload
            $table->string('file');

            // OCR Result
            $table->longText('hasil_ocr')->nullable();

            // Status OCR
            $table->enum('status_ocr', [

                'PENDING',
                'BERHASIL',
                'GAGAL'

            ])->default('PENDING');

            // OCR Process Time
            $table->timestamp('ocr_processed_at')->nullable();

            // Upload User
            $table->foreignId('uploaded_by')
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
        Schema::dropIfExists('dokumen');
    }
};