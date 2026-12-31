<?php

/**
 * Tujuan file: Membuat tabel banners untuk menyimpan daftar banner promosi
 * yang ditampilkan pada halaman beranda TokoKita.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel banners.
     */
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('image_path', 255);
            $table->string('target_url', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order'], 'idx_banners_active_sort');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel banners.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
