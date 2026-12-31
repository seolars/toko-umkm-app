<?php

/**
 * Tujuan file: Menambahkan 18 indeks komposit pelaporan dan analitik pada tabel
 * operasional eksisting untuk mempercepat eksekusi query RPT-01 s.d. RPT-12.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi penambahan indeks komposit untuk kebutuhan laporan.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Mempercepat query pertumbuhan pembeli baru per periode pada RPT-10
            $table->index(['role', 'created_at'], 'idx_users_role_created');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->index(['status', 'verified_at'], 'idx_stores_status_verified');
            $table->index('created_at', 'idx_stores_created_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['store_id', 'status', 'stock', 'min_stock_threshold'], 'idx_products_store_stock');
            $table->index(['store_id', 'status', 'rating_avg', 'total_sold'], 'idx_products_store_perf');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->index(['product_id', 'stock', 'min_stock_threshold'], 'idx_variants_product_stock');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->index(['store_id', 'type', 'created_at'], 'idx_stock_movements_store_type_date');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index(['method', 'status', 'paid_at'], 'idx_payments_method_status_paid');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['store_id', 'status', 'completed_at'], 'idx_orders_store_status_completed');
            $table->index(['store_id', 'status', 'user_id', 'completed_at'], 'idx_orders_store_customer');
            // Covering index untuk agregasi total belanja & retensi pembeli (RPT-08) tanpa membaca JSON/text
            $table->index(
                ['store_id', 'status', 'user_id', 'completed_at', 'total_amount'],
                'idx_orders_store_customer_spend'
            );
            $table->index(['store_id', 'paid_at', 'shipped_at'], 'idx_orders_store_paid_shipped');
            $table->index(['refund_status', 'status', 'updated_at'], 'idx_orders_refund_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Covering index untuk kalkulasi HPP, qty, dan line_total pada RPT-03 & RPT-04
            $table->index(
                ['order_id', 'product_id', 'variant_id', 'qty', 'sell_price', 'cost_price', 'line_total'],
                'idx_order_items_covering'
            );
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->index(['store_id', 'created_at', 'status'], 'idx_complaints_store_created');
        });

        Schema::table('store_expenses', function (Blueprint $table) {
            // Covering index untuk SUM(amount) per kategori biaya dan periode pada RPT-03
            $table->index(['store_id', 'expense_date', 'category', 'amount'], 'idx_store_expenses_covering');
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->index(['store_id', 'type', 'created_at'], 'idx_wallet_tx_store_type_date');
        });

        Schema::table('payout_requests', function (Blueprint $table) {
            $table->index(['status', 'processed_at'], 'idx_payouts_status_processed');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus seluruh indeks pelaporan tambahan.
     */
    public function down(): void
    {
        Schema::table('payout_requests', function (Blueprint $table) {
            $table->dropIndex('idx_payouts_status_processed');
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex('idx_wallet_tx_store_type_date');
        });

        Schema::table('store_expenses', function (Blueprint $table) {
            $table->dropIndex('idx_store_expenses_covering');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropIndex('idx_complaints_store_created');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_covering');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_store_status_completed');
            $table->dropIndex('idx_orders_store_customer');
            $table->dropIndex('idx_orders_store_customer_spend');
            $table->dropIndex('idx_orders_store_paid_shipped');
            $table->dropIndex('idx_orders_refund_status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_method_status_paid');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex('idx_stock_movements_store_type_date');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex('idx_variants_product_stock');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_store_stock');
            $table->dropIndex('idx_products_store_perf');
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropIndex('idx_stores_status_verified');
            $table->dropIndex('idx_stores_created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_created');
        });
    }
};
