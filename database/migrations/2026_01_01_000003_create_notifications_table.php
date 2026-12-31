<?php

/**
 * Tujuan file: Membuat tabel notifications polimorfik standar Laravel untuk
 * menyimpan notifikasi in-app bagi pembeli, pemilik toko, dan admin.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel notifications.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 255);
            // Kolom polimorfik tanpa FK fisik agar fleksibel merujuk ke model notifiable
            $table->string('notifiable_type', 255);
            $table->unsignedBigInteger('notifiable_id');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id'], 'idx_notifications_notifiable');
            $table->index('read_at', 'idx_notifications_read_at');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel notifications.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
