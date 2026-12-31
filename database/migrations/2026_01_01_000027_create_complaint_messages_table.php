<?php

/**
 * Tujuan file: Membuat tabel complaint_messages bersifat append-only untuk
 * menyimpan riwayat percakapan pada ruang penyelesaian komplain.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel complaint_messages.
     */
    public function up(): void
    {
        Schema::create('complaint_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->restrictOnDelete();
            $table->text('message');
            $table->timestamp('created_at')->nullable();

            $table->index(['complaint_id', 'created_at'], 'idx_complaint_messages_date');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel complaint_messages.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint_messages');
    }
};
