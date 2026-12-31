<?php

/**
 * Tujuan file: Membuat tabel order_items untuk menyimpan rincian item pesanan
 * lengkap dengan snapshot nama, varian, SKU, harga jual, dan HPP saat transaksi.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel order_items.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->string('product_name', 255);
            $table->string('variant_name', 150)->nullable();
            $table->string('sku', 100);
            $table->unsignedInteger('weight_grams');
            // Snapshot harga jual dan HPP agar laporan keuangan RPT-03 akurat meski master produk berubah
            $table->decimal('sell_price', 15, 2);
            $table->decimal('cost_price', 15, 2);
            $table->unsignedInteger('qty');
            $table->decimal('line_total', 15, 2);
            $table->timestamps();

            $table->index('order_id', 'idx_order_items_order');
            $table->index('product_id', 'idx_order_items_product');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel order_items.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
