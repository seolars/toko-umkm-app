<?php

/**
 * Tujuan file: Model Eloquent untuk tabel order_items (snapshot harga & HPP saat transaksi).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'variant_id', 'product_name', 'variant_name',
        'sku', 'weight_grams', 'sell_price', 'cost_price', 'qty', 'line_total',
    ];

    protected $casts = [
        'weight_grams' => 'integer',
        'sell_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'qty' => 'integer',
        'line_total' => 'decimal:2',
    ];

    /**
     * Relasi ke pesanan induk.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke produk asli.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke varian asli (jika ada).
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    /**
     * Relasi 1-to-1 ke ulasan terverifikasi item ini.
     */
    public function review(): HasOne
    {
        return $this->hasOne(ProductReview::class);
    }
}
