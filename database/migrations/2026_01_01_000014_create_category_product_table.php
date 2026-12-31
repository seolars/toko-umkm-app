<?php

/**
 * Tujuan file: Membuat tabel pivot category_product untuk relasi Many-to-Many (1NF)
 * antara tabel categories dan products beserta penanda kategori utama (is_primary).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel category_product.
     */
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            // Penanda kategori utama untuk mencegah penghitungan ganda omzet kategori pada RPT-04
            $table->boolean('is_primary')->default(false);
            $table->timestamp('created_at')->nullable();

            $table->unique(['category_id', 'product_id'], 'uq_category_product');
            $table->index(['product_id', 'is_primary'], 'idx_category_product_primary');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel category_product.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
