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
        Schema::create('hasil_extraction', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELATION
            |--------------------------------------------------------------------------
            */

            $table->foreignId('hasil_ocr_id')
                  ->constrained('hasil_ocr')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | EXTRACTION
            |--------------------------------------------------------------------------
            */

            $table->string('field_name');

            $table->text('field_value')
                  ->nullable();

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
     * Reverse migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_extraction');
    }
};