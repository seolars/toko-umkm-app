<?php

/**
 * Tujuan file: Membuat tabel stores untuk menyimpan profil toko UMKM, status
 * verifikasi/operasional, rekening pencairan dana, dan saldo wallet toko.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel stores.
     */
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            // Relasi 1-to-1 antara user pemilik UMKM dan toko
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('primary_category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description');
            $table->string('logo_path', 255)->nullable();
            $table->string('banner_path', 255)->nullable();
            $table->string('identity_doc_path', 255)->nullable();
            $table->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $table->string('city_name', 150);
            $table->text('address');
            $table->string('operating_hours', 150)->nullable();
            $table->enum('status', ['pending', 'active', 'rejected', 'suspended'])->default('pending');
            $table->boolean('is_open')->default(true);
            $table->text('rejection_reason')->nullable();
            $table->text('suspension_reason')->nullable();
            $table->string('bank_name', 100);
            $table->string('bank_account_number', 50);
            $table->string('bank_account_holder', 150);
            $table->decimal('wallet_balance', 15, 2)->default(0.00);
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_open'], 'idx_stores_status_open');
            $table->index('city_id', 'idx_stores_city');
            $table->index('primary_category_id', 'idx_stores_category');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel stores.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
