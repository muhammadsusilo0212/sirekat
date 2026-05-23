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
        Schema::create('kk_anggota', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELASI OCR
            |--------------------------------------------------------------------------
            */

            $table->foreignId('hasil_ocr_id')
                ->constrained('hasil_ocr')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | DATA ANGGOTA
            |--------------------------------------------------------------------------
            */

            $table->string('nama')->nullable();

            $table->string('nik', 30)->nullable();

            $table->string('jenis_kelamin')->nullable();

            $table->string('tempat_lahir')->nullable();

            $table->date('tanggal_lahir')->nullable();

            $table->string('agama')->nullable();

            $table->string('pendidikan')->nullable();

            $table->string('pekerjaan')->nullable();

            /*
            |--------------------------------------------------------------------------
            | KELUARGA
            |--------------------------------------------------------------------------
            */

            $table->string('status_perkawinan')
                ->nullable();

            $table->string('status_hubungan')
                ->nullable();

            $table->string('ayah')->nullable();

            $table->string('ibu')->nullable();

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $table->decimal(
                'confidence',
                5,
                2
            )->nullable();

            $table->boolean('is_valid')
                ->default(true);

            $table->text('catatan')
                ->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kk_anggota');
    }
};
