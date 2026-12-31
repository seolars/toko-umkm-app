<?php

/**
 * Tujuan file: Membuat tabel shipping_rates untuk menyimpan tarif ongkos kirim
 * internal per kg berdasarkan kurir dan rute kota asal ke kota tujuan.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel shipping_rates.
     */
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_id')->constrained('couriers')->cascadeOnDelete();
            // Kedua kolom zona merujuk ke tabel cities sebagai referensi kota asal dan tujuan
            $table->foreignId('origin_zone')->constrained('cities')->restrictOnDelete();
            $table->foreignId('destination_zone')->constrained('cities')->restrictOnDelete();
            $table->decimal('rate_per_kg', 12, 2);
            $table->string('estimated_days', 50);
            $table->boolean('is_fallback')->default(false);
            $table->timestamps();

            $table->unique(['courier_id', 'origin_zone', 'destination_zone'], 'uq_shipping_rate_route');
            $table->index(['courier_id', 'is_fallback'], 'idx_shipping_rate_fallback');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel shipping_rates.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
