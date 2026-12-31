<?php

/**
 * Tujuan file: Model Eloquent untuk tabel payments (parent payment checkout multi-toko).
 */

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_code', 'user_id', 'method', 'grand_total', 'status',
        'snap_token', 'proof_path', 'sender_bank', 'sender_name',
        'paid_amount', 'rejection_reason', 'verified_by',
        'payment_deadline', 'uploaded_at', 'paid_at',
    ];

    protected $casts = [
        'status' => PaymentStatus::class,
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'payment_deadline' => 'datetime',
        'uploaded_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * Relasi ke pembeli pembuat pembayaran.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke admin verifikator pembayaran manual.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Relasi ke split-orders yang dinaungi parent payment ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
