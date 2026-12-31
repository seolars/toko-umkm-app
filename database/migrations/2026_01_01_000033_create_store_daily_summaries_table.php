<?php

/**
 * Tujuan file: Membuat tabel summary store_daily_summaries untuk menyimpan agregasi
 * harian omzet, HPP, biaya operasional, laba bersih, dan status pesanan per toko.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel store_daily_summaries.
     */
    public function up(): void
    {
        Schema::create('store_daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->date('summary_date');
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->unsignedInteger('cancelled_orders_count')->default(0);
            $table->unsignedInteger('items_sold_count')->default(0);
            $table->decimal('gross_sales', 15, 2)->default(0.00);
            $table->decimal('discount_total', 15, 2)->default(0.00);
            $table->decimal('shipping_total', 15, 2)->default(0.00);
            $table->decimal('net_sales', 15, 2)->default(0.00);
            $table->decimal('cogs_total', 15, 2)->default(0.00);
            $table->decimal('platform_fee_total', 15, 2)->default(0.00);
            $table->decimal('operating_expenses_total', 15, 2)->default(0.00);
            // Kolom laba dapat bernilai negatif (rugi) sehingga tidak menggunakan unsigned
            $table->decimal('gross_profit', 15, 2)->default(0.00);
            $table->decimal('net_profit', 15, 2)->default(0.00);
            $table->unsignedInteger('new_customers_count')->default(0);
            $table->unsignedInteger('repeat_customers_count')->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'summary_date'], 'uq_store_daily_summary');
            $table->index(['summary_date', 'net_sales'], 'idx_store_daily_date_sales');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel store_daily_summaries.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_daily_summaries');
    }
};
