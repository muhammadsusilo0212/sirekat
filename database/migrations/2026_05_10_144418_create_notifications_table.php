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
        Schema::create('notifications', function (Blueprint $table) {

            $table->id();

            // User tujuan notif
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Relasi Pengajuan
            $table->foreignId('pengajuan_id')
                  ->nullable()
                  ->constrained('pengajuan')
                  ->cascadeOnDelete();

            // Judul notif
            $table->string('title');

            // Isi notif
            $table->text('message');

            // Status baca
            $table->boolean('is_read')
                  ->default(false);

            // Waktu dibaca
            $table->timestamp('read_at')
                  ->nullable();

            // Timestamp Laravel
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};