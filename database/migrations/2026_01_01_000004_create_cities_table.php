<?php

/**
 * Tujuan file: Membuat tabel cities sebagai master kota/kabupaten dan kode zona
 * pengiriman internal TokoKita untuk asal toko, alamat pembeli, dan tarif ongkir.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel cities.
     */
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('province', 100);
            $table->string('name', 150);
            $table->string('zone_code', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['province', 'name'], 'idx_cities_province_name');
            $table->index('zone_code', 'idx_cities_zone_code');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel cities.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
