<?php

/**
 * Tujuan file: Membuat tabel product_reviews untuk menyimpan rating dan ulasan
 * terverifikasi (1 ulasan per order item) beserta balasan pemilik toko.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel product_reviews.
     */
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            // Unique constraint memastikan maksimal 1 ulasan terverifikasi per order item
            $table->foreignId('order_item_id')->unique()->constrained('order_items')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->string('photo_path', 255)->nullable();
            $table->text('seller_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->boolean('is_hidden')->default(false);
            $table->text('hidden_reason')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'is_hidden', 'created_at'], 'idx_reviews_product_visible');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel product_reviews.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
    }
};
