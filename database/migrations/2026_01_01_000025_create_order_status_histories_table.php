<?php

/**
 * Tujuan file: Membuat tabel order_status_histories bersifat append-only untuk
 * mencatat timeline kronologis perubahan status pesanan.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel order_status_histories.
     */
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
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
            ]);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->index(['order_id', 'created_at'], 'idx_order_histories_order_date');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel order_status_histories.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
