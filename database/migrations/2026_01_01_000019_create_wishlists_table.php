<?php

/**
 * Tujuan file: Membuat tabel wishlists untuk menyimpan daftar produk favorit
 * pembeli secara unik per pasangan user dan produk.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel wishlists.
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->unique(['user_id', 'product_id'], 'uq_wishlists_user_product');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel wishlists.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
