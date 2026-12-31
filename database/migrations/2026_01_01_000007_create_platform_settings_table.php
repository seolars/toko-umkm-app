<?php

/**
 * Tujuan file: Membuat tabel platform_settings untuk menyimpan konfigurasi global
 * platform seperti persentase komisi layanan, batas minimal payout, dan info escrow.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel platform_settings.
     */
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value');
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel platform_settings.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
