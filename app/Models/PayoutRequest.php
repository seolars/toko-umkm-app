<?php

/**
 * Tujuan file: Model Eloquent untuk tabel payout_requests (pengajuan pencairan dana toko).
 */

namespace App\Models;

use App\Enums\PayoutStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayoutRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'amount',
        'bank_snapshot',
        'status',
        'notes',
        'transfer_proof_path',
        'rejection_reason',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'bank_snapshot' => 'array',
        'status' => PayoutStatus::class,
        'processed_at' => 'datetime',
    ];

    /**
     * Relasi ke toko pengaju pencairan dana.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke admin yang memproses pencairan.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
