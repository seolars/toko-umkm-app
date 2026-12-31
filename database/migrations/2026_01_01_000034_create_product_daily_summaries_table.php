<?php

/**
 * Tujuan file: Membuat tabel summary product_daily_summaries untuk menyimpan agregasi
 * harian unit terjual, omzet, HPP, dan estimasi profit per produk atau varian.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel product_daily_summaries.
     */
    public function up(): void
    {
        Schema::create('product_daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            // variant_key bernilai 0 jika produk tanpa varian agar unique constraint MySQL tetap efektif
            $table->unsignedBigInteger('variant_key')->default(0);
            $table->date('summary_date');
            $table->unsignedInteger('orders_count')->default(0);
            $table->unsignedInteger('units_sold')->default(0);
            $table->decimal('gross_revenue', 15, 2)->default(0.00);
            $table->decimal('cogs_total', 15, 2)->default(0.00);
            $table->decimal('estimated_profit', 15, 2)->default(0.00);
            $table->timestamps();

            $table->unique(
                ['store_id', 'product_id', 'variant_key', 'summary_date'],
                'uq_product_daily_summary'
            );
            $table->index(['store_id', 'summary_date', 'units_sold'], 'idx_prod_daily_store_units');
            $table->index(['store_id', 'summary_date', 'gross_revenue'], 'idx_prod_daily_store_rev');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel product_daily_summaries.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_daily_summaries');
    }
};
