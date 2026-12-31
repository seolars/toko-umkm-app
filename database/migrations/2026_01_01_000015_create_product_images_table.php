<?php

/**
 * Tujuan file: Membuat tabel product_images untuk menyimpan galeri multi-foto
 * produk UMKM beserta urutan tampilan dan penanda foto utama.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel product_images.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'is_primary', 'sort_order'], 'idx_product_images_primary');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel product_images.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
