<?php

/**
 * Tujuan file: Membuat tabel summary platform_daily_summaries untuk menyimpan agregasi
 * harian pertumbuhan pengguna/UMKM, GMV, komisi platform, pembayaran, payout, dan refund.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel platform_daily_summaries.
     */
    public function up(): void
    {
        Schema::create('platform_daily_summaries', function (Blueprint $table) {
            $table->id();
            $table->date('summary_date')->unique();
            $table->unsignedInteger('new_buyers_count')->default(0);
            $table->unsignedInteger('new_stores_count')->default(0);
            $table->unsignedInteger('active_stores_count')->default(0);
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->unsignedInteger('cancelled_orders_count')->default(0);
            $table->decimal('gmv_total', 15, 2)->default(0.00);
            $table->decimal('platform_fee_total', 15, 2)->default(0.00);
            $table->decimal('manual_payment_total', 15, 2)->default(0.00);
            $table->decimal('midtrans_payment_total', 15, 2)->default(0.00);
            $table->decimal('payout_approved_total', 15, 2)->default(0.00);
            $table->decimal('refund_total', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel platform_daily_summaries.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_daily_summaries');
    }
};
