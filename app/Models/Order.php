<?php

/**
 * Tujuan file: Model Eloquent untuk tabel orders (pesanan terpisah per toko / split-order).
 */

namespace App\Models;

use App\Enums\OrderRefundStatus;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id', 'user_id', 'store_id', 'voucher_id', 'courier_id',
        'invoice_number', 'shipping_address_snapshot', 'courier_name',
        'shipping_cost', 'subtotal', 'discount_amount', 'platform_fee',
        'total_amount', 'buyer_note', 'status', 'refund_status',
        'cancel_reason', 'tracking_number', 'paid_at', 'shipped_at', 'completed_at',
    ];

    protected $casts = [
        'shipping_address_snapshot' => 'array',
        'shipping_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => OrderStatus::class,
        'refund_status' => OrderRefundStatus::class,
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Relasi ke parent payment.
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Relasi ke pengguna pembeli.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Alias relasi ke pembeli untuk keterbacaan domain penjual.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke toko UMKM pemilik pesanan.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke voucher toko yang digunakan (jika ada).
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    /**
     * Relasi ke master kurir pengiriman.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * Relasi ke seluruh snapshot item pesanan.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke kronologi status pesanan.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /**
     * Relasi 1-to-1 ke komplain sengketa (jika ada).
     */
    public function complaint(): HasOne
    {
        return $this->hasOne(Complaint::class);
    }
}
