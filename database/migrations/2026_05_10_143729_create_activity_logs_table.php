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
        Schema::create('activity_logs', function (Blueprint $table) {

            $table->id();

            // Relasi Pengajuan
            $table->foreignId('pengajuan_id')
                  ->nullable()
                  ->constrained('pengajuan')
                  ->cascadeOnDelete();

            // User Pelaku Aktivitas
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Aktivitas
            $table->string('aktivitas');

            // Detail tambahan
            $table->text('deskripsi')->nullable();

            // IP Address
            $table->string('ip_address')->nullable();

            // User Agent Browser
            $table->text('user_agent')->nullable();

            // Timestamp Laravel
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};