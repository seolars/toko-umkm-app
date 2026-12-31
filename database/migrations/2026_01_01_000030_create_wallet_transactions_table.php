<?php

/**
 * Tujuan file: Membuat tabel wallet_transactions bersifat append-only sebagai buku
 * besar (ledger) mutasi saldo wallet toko UMKM untuk mendukung laporan RPT-09.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel wallet_transactions.
     */
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->enum('type', [
                'order_earning',
                'payout_hold',
                'payout_completed',
                'payout_refund',
            ]);
            // amount bersifat signed agar bisa mencatat kredit (+) maupun penahanan payout (-)
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_after', 15, 2);
            // Referensi polimorfik ke model Order atau PayoutRequest tanpa FK fisik
            $table->string('reference_type', 255)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('description', 255);
            $table->timestamp('created_at')->nullable();

            $table->index(['store_id', 'created_at'], 'idx_wallet_tx_store_date');
            $table->index(['reference_type', 'reference_id'], 'idx_wallet_tx_ref');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel wallet_transactions.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
