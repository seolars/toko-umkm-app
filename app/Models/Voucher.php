<?php

/**
 * Tujuan file: Model Eloquent untuk tabel vouchers (voucher diskon mandiri toko).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id', 'code', 'discount_type', 'value', 'max_discount',
        'min_purchase', 'quota', 'used_count', 'start_at', 'end_at', 'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'quota' => 'integer',
        'used_count' => 'integer',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke toko penerbit voucher.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke riwayat penggunaan voucher.
     */
    public function usages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    /**
     * Relasi ke pesanan yang memakai voucher ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
