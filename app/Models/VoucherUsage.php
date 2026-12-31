<?php

/**
 * Tujuan file: Model Eloquent untuk tabel voucher_usages (riwayat pemakaian voucher).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherUsage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['voucher_id', 'user_id', 'order_id', 'discount_amount', 'used_at'];

    protected $casts = ['discount_amount' => 'decimal:2', 'used_at' => 'datetime'];

    /**
     * Relasi ke voucher.
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * Relasi ke pengguna pembeli.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke pesanan terkait.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
