<?php

/**
 * Tujuan file: Membuat tabel stock_movements bersifat append-only sebagai log audit
 * kronologis seluruh perubahan stok produk/varian untuk inventaris dan RPT-06.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel stock_movements.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->enum('type', [
                'initial',
                'restock',
                'opname',
                'sale_reserve',
                'cancel_restock',
                'expired_restock',
                'seller_reject_restock',
            ]);
            // qty_change menggunakan signed integer karena bernilai positif (masuk) atau negatif (keluar)
            $table->integer('qty_change');
            $table->integer('stock_before');
            $table->integer('stock_after');
            // Referensi polimorfik ke model Order atau null jika mutasi manual
            $table->string('reference_type', 255)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->index(['store_id', 'created_at'], 'idx_stock_movements_store_date');
            $table->index(['product_id', 'variant_id', 'created_at'], 'idx_stock_movements_item_date');
            $table->index(['reference_type', 'reference_id'], 'idx_stock_movements_ref');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel stock_movements.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
