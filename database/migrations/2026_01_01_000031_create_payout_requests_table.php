<?php

/**
 * Tujuan file: Membuat tabel payout_requests untuk mencatat pengajuan pencairan
 * dana toko UMKM beserta snapshot rekening dan bukti transfer dari Admin.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel payout_requests.
     */
    public function up(): void
    {
        Schema::create('payout_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->json('bank_snapshot');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->string('transfer_proof_path', 255)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status', 'created_at'], 'idx_payouts_store_status');
            $table->index(['status', 'created_at'], 'idx_payouts_status_date');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel payout_requests.
     */
    public function down(): void
    {
        Schema::dropIfExists('payout_requests');
    }
};
