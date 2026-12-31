<?php

/**
 * Tujuan file: Membuat tabel products untuk katalog produk UMKM lengkap dengan
 * harga jual, harga modal (HPP), stok, batas minimum stok, dan soft deletes.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel products.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->string('sku', 100);
            $table->text('description');
            $table->enum('condition', ['new', 'used'])->default('new');
            $table->unsignedInteger('weight_grams')->default(100);
            $table->decimal('sell_price', 15, 2);
            // HPP/modal untuk perhitungan laba kotor dan laba bersih pada RPT-03
            $table->decimal('cost_price', 15, 2)->default(0.00);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock_threshold')->default(5);
            $table->unsignedInteger('min_order')->default(1);
            $table->boolean('has_variants')->default(false);
            $table->enum('status', ['active', 'draft', 'taken_down'])->default('active');
            $table->text('moderation_note')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->unsignedInteger('total_sold')->default(0);
            $table->timestamps();
            // SoftDeletes agar referensi order_items historis tetap terjaga
            $table->softDeletes();

            $table->unique(['store_id', 'sku'], 'uq_products_store_sku');
            $table->index(['store_id', 'status'], 'idx_products_store_status');
            $table->index(['status', 'total_sold'], 'idx_products_best_selling');
            $table->index(['status', 'sell_price'], 'idx_products_price');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel products.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
