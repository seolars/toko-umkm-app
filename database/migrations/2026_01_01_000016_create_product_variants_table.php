<?php

/**
 * Tujuan file: Membuat tabel product_variants untuk mendukung varian produk 1 tingkat
 * (misal ukuran/rasa) dengan SKU, harga jual, HPP, dan stok independen.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel product_variants.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('sku', 100);
            $table->decimal('sell_price', 15, 2);
            $table->decimal('cost_price', 15, 2)->default(0.00);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock_threshold')->default(5);
            $table->timestamps();

            $table->unique(['product_id', 'sku'], 'uq_variant_product_sku');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel product_variants.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
