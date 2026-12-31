<?php

/**
 * Tujuan file: Membuat tabel user_addresses untuk menyimpan multi-alamat
 * pengiriman milik pembeli beserta penanda alamat utama (is_default).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel user_addresses.
     */
    public function up(): void
    {
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('label', 100);
            $table->string('recipient_name', 255);
            $table->string('phone', 30);
            $table->string('province', 100);
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->string('city_name', 150);
            $table->string('district', 150);
            $table->text('address_line');
            $table->string('postal_code', 15);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_default'], 'idx_user_addresses_default');
            $table->index('city_id', 'idx_user_addresses_city');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel user_addresses.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
