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
        Schema::table('dokumen', function (Blueprint $table) {

            // Nama file asli upload
            $table->string('original_name')
                  ->nullable()
                  ->after('file');

            // Ukuran file
            $table->bigInteger('file_size')
                  ->nullable()
                  ->after('original_name');

            // Mime type
            $table->string('mime_type')
                  ->nullable()
                  ->after('file_size');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dokumen', function (Blueprint $table) {

            $table->dropColumn([
                'original_name',
                'file_size',
                'mime_type'
            ]);

        });
    }
};