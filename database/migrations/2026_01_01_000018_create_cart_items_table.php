<?php

/**
 * Tujuan file: Membuat tabel cart_items untuk menyimpan item keranjang belanja
 * pembeli yang dikelompokkan per toko UMKM.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel cart_items.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->timestamps();

            $table->index(['user_id', 'store_id'], 'idx_cart_items_user_store');
            $table->index(['user_id', 'product_id', 'variant_id'], 'idx_cart_items_unique_lookup');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel cart_items.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
