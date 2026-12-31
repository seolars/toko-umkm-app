<?php

/**
 * Tujuan file: Membuat tabel complaints untuk mencatat pengajuan komplain/retur
 * pembeli dan keputusan mediasi dari Admin Platform (maksimal 1 per order).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel complaints.
     */
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            // Unique constraint menegakkan aturan maksimal 1 sengketa komplain per order
            $table->foreignId('order_id')->unique()->constrained('orders')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->enum('category', ['damaged', 'mismatch', 'missing_item']);
            $table->text('description');
            $table->enum('desired_solution', ['refund', 'resend']);
            $table->string('evidence_path', 255);
            $table->enum('status', [
                'open',
                'seller_agreed',
                'escalated_to_admin',
                'resolved_refund',
                'resolved_seller',
            ])->default('open');
            $table->text('seller_response')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status'], 'idx_complaints_store_status');
            $table->index(['status', 'created_at'], 'idx_complaints_status_date');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel complaints.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
