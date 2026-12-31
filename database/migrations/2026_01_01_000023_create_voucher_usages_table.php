<?php

/**
 * Tujuan file: Membuat tabel voucher_usages untuk mencatat riwayat penggunaan
 * voucher per pesanan dan mengontrol batas pemakaian oleh pembeli.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel voucher_usages.
     */
    public function up(): void
    {
        Schema::create('voucher_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('vouchers')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('discount_amount', 15, 2);
            $table->dateTime('used_at');

            $table->index(['voucher_id', 'user_id'], 'idx_voucher_usages_user');
            $table->index('order_id', 'idx_voucher_usages_order');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel voucher_usages.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_usages');
    }
};
