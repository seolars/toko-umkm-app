<?php

/**
 * Tujuan file: Membuat tabel couriers untuk master data ekspedisi/kurir pengiriman
 * yang didukung oleh platform TokoKita.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel couriers.
     */
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel couriers.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
