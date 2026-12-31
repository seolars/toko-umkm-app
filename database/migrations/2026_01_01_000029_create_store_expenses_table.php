<?php

/**
 * Tujuan file: Membuat tabel store_expenses untuk mencatat pengeluaran operasional
 * toko UMKM sebagai komponen pengurang laba bersih pada laporan RPT-03.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel store_expenses.
     */
    public function up(): void
    {
        Schema::create('store_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->date('expense_date');
            $table->enum('category', ['packaging', 'raw_material', 'marketing', 'utility', 'other']);
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('receipt_path', 255)->nullable();
            $table->timestamps();

            $table->index(['store_id', 'expense_date', 'category'], 'idx_store_expenses_date_cat');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel store_expenses.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_expenses');
    }
};
