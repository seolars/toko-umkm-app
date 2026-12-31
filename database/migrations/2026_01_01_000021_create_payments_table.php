<?php

/**
 * Tujuan file: Membuat tabel payments sebagai parent payment satu transaksi checkout
 * yang membawahi satu atau lebih split orders per toko UMKM.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel payments.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 60)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('method', ['manual_transfer', 'midtrans_snap']);
            $table->decimal('grand_total', 15, 2);
            $table->enum('status', [
                'unpaid',
                'waiting_verification',
                'paid',
                'rejected',
                'expired',
                'failed',
            ])->default('unpaid');
            $table->string('snap_token', 255)->nullable();
            $table->string('proof_path', 255)->nullable();
            $table->string('sender_bank', 100)->nullable();
            $table->string('sender_name', 150)->nullable();
            $table->decimal('paid_amount', 15, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('payment_deadline');
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'payment_deadline'], 'idx_payments_status_deadline');
            $table->index(['user_id', 'created_at'], 'idx_payments_user_date');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel payments.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
