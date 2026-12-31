<?php

/**
 * Tujuan file: Membuat tabel password_reset_tokens standar Laravel 10 untuk
 * menyimpan token pemulihan kata sandi pengguna.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel password_reset_tokens.
     */
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 255)->primary();
            $table->string('token', 255);
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel password_reset_tokens.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
