<?php

/**
 * Tujuan file: Membuat tabel users untuk menyimpan akun pengguna platform TokoKita
 * (pembeli umum, pemilik toko UMKM, dan admin platform) beserta soft deletes.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel users.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->string('phone', 30);
            $table->string('password', 255);
            $table->string('avatar_path', 255)->nullable();
            $table->enum('role', ['buyer', 'seller', 'admin'])->default('buyer');
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            // SoftDeletes menjaga jejak transaksi, ulasan, dan audit log historis tetap utuh
            $table->softDeletes();

            $table->index(['role', 'is_active'], 'idx_users_role_active');
            $table->index('created_at', 'idx_users_created_at');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel users.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
