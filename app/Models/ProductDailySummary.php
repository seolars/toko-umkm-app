<?php

/**
 * Tujuan file: Model Eloquent untuk tabel summary performa produk harian (product_daily_summaries).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductDailySummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'product_id',
        'variant_id',
        'variant_key',
        'summary_date',
        'orders_count',
        'units_sold',
        'gross_revenue',
        'cogs_total',
        'estimated_profit',
    ];

    protected $casts = [
        'variant_key' => 'integer',
        'summary_date' => 'date',
        'orders_count' => 'integer',
        'units_sold' => 'integer',
        'gross_revenue' => 'decimal:2',
        'cogs_total' => 'decimal:2',
        'estimated_profit' => 'decimal:2',
    ];

    /**
     * Relasi ke toko pemilik produk.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke produk terkait.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke varian produk (opsional).
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}
