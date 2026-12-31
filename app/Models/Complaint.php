<?php

/**
 * Tujuan file: Model Eloquent untuk tabel complaints (komplain & retur pesanan).
 */

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'store_id',
        'category',
        'description',
        'desired_solution',
        'evidence_path',
        'status',
        'seller_response',
        'resolved_by',
        'resolution_note',
        'resolved_at',
    ];

    protected $casts = [
        'status' => ComplaintStatus::class,
        'resolved_at' => 'datetime',
    ];

    /**
     * Relasi ke pesanan yang dikomplain.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke pembeli pengaju komplain.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke toko yang bersengketa.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke admin/penyelesai komplain.
     */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * Relasi ke pesan-pesan diskusi pada komplain.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ComplaintMessage::class);
    }
}
