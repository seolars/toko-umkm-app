<?php

/**
 * Tujuan file: Model Eloquent untuk tabel summary analitik platform harian (platform_daily_summaries).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlatformDailySummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'summary_date',
        'new_buyers_count',
        'new_stores_count',
        'active_stores_count',
        'completed_orders_count',
        'cancelled_orders_count',
        'gmv_total',
        'platform_fee_total',
        'manual_payment_total',
        'midtrans_payment_total',
        'payout_approved_total',
        'refund_total',
    ];

    protected $casts = [
        'summary_date' => 'date',
        'new_buyers_count' => 'integer',
        'new_stores_count' => 'integer',
        'active_stores_count' => 'integer',
        'completed_orders_count' => 'integer',
        'cancelled_orders_count' => 'integer',
        'gmv_total' => 'decimal:2',
        'platform_fee_total' => 'decimal:2',
        'manual_payment_total' => 'decimal:2',
        'midtrans_payment_total' => 'decimal:2',
        'payout_approved_total' => 'decimal:2',
        'refund_total' => 'decimal:2',
    ];
}
