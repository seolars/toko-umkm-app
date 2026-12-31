<?php

/**
 * Tujuan file: Membuat tabel audit_logs bersifat append-only untuk mencatat
 * jejak audit aktivitas krusial beserta snapshot nilai lama dan nilai baru.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi pembuatan tabel audit_logs.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            // Kolom polimorfik tanpa FK fisik agar dapat merujuk ke berbagai model domain
            $table->string('auditable_type', 255);
            $table->unsignedBigInteger('auditable_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['user_id', 'created_at'], 'idx_audit_logs_user_date');
            $table->index(['auditable_type', 'auditable_id'], 'idx_audit_logs_auditable');
            $table->index('action', 'idx_audit_logs_action');
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus tabel audit_logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
