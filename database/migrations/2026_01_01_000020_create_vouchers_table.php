<?php

/**
 * Tujuan file: Membuat tabel vouchers untuk menyimpan kode promo diskon mandiri
 * yang diterbitkan oleh masing-masing toko UMKM beserta soft deletes.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel vouchers.
     */
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('code', 50);
            $table->enum('discount_type', ['percentage', 'fixed_amount']);
            $table->decimal('value', 15, 2);
            $table->decimal('max_discount', 15, 2)->nullable();
            $table->decimal('min_purchase', 15, 2)->default(0.00);
            $table->unsignedInteger('quota');
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            // SoftDeletes agar histori pemakaian voucher pada orders lama tetap terjaga
            $table->softDeletes();

            $table->unique(['store_id', 'code'], 'uq_vouchers_store_code');
            $table->index(['store_id', 'is_active', 'start_at', 'end_at'], 'idx_vouchers_active_period');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel vouchers.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
