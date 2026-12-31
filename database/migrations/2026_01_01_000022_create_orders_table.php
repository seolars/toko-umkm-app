<?php

/**
 * Tujuan file: Membuat tabel orders untuk menyimpan pesanan terpisah per toko (split-order)
 * beserta snapshot alamat, biaya layanan platform, status pesanan, dan indeks pelaporan.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel orders.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('couriers')->nullOnDelete();
            $table->string('invoice_number', 60)->unique();
            // Snapshot alamat tujuan & nama kurir agar invoice historis tidak berubah
            $table->json('shipping_address_snapshot');
            $table->string('courier_name', 150);
            $table->decimal('shipping_cost', 15, 2)->default(0.00);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('platform_fee', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2);
            $table->text('buyer_note')->nullable();
            $table->enum('status', [
                'pending_payment',
                'waiting_verification',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
                'disputed',
                'refunded',
            ])->default('pending_payment');
            $table->enum('refund_status', [
                'none',
                'pending_refund',
                'approved',
                'refunded',
            ])->default('none');
            $table->text('cancel_reason')->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Indeks komposit untuk dashboard operasional dan 12 laporan analitik
            $table->index(['store_id', 'status', 'created_at'], 'idx_orders_store_status_date');
            $table->index(['user_id', 'status', 'created_at'], 'idx_orders_user_status_date');
            $table->index(['status', 'completed_at'], 'idx_orders_completed_at');
            $table->index('payment_id', 'idx_orders_payment');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
