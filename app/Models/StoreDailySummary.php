<?php

/**
 * Tujuan file: Model Eloquent untuk tabel summary laporan harian per toko (store_daily_summaries).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreDailySummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'summary_date',
        'completed_orders_count',
        'cancelled_orders_count',
        'items_sold_count',
        'gross_sales',
        'discount_total',
        'shipping_total',
        'net_sales',
        'cogs_total',
        'platform_fee_total',
        'operating_expenses_total',
        'gross_profit',
        'net_profit',
        'new_customers_count',
        'repeat_customers_count',
    ];

    protected $casts = [
        'summary_date' => 'date',
        'completed_orders_count' => 'integer',
        'cancelled_orders_count' => 'integer',
        'items_sold_count' => 'integer',
        'gross_sales' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'net_sales' => 'decimal:2',
        'cogs_total' => 'decimal:2',
        'platform_fee_total' => 'decimal:2',
        'operating_expenses_total' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'net_profit' => 'decimal:2',
        'new_customers_count' => 'integer',
        'repeat_customers_count' => 'integer',
    ];

    /**
     * Relasi ke toko terkait ringkasan.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
