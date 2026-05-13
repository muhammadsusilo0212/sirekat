<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations.
     */
    public function up(): void
    {
        Schema::create('hasil_ocr', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELATION
            |--------------------------------------------------------------------------
            */

            $table->foreignId('dokumen_id')
                  ->constrained('dokumen')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | OCR RESULT
            |--------------------------------------------------------------------------
            */

            $table->longText('hasil_text')
                  ->nullable();

            $table->decimal(
                'confidence',
                5,
                2
            )->nullable();

            /*
            |--------------------------------------------------------------------------
            | VALIDASI
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_valid')
                  ->default(false);

            $table->text('catatan')
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | PROCESS
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [

                'PENDING',
                'SUCCESS',
                'FAILED'

            ])->default('PENDING');

            $table->timestamp('processed_at')
                  ->nullable();

            $table->foreignId('processed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

        });
    }

    /**
     * Reverse migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_ocr');
    }
};