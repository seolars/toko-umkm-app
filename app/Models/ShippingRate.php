<?php

/**
 * Tujuan file: Model Eloquent untuk tabel shipping_rates yang menyimpan tarif
 * ongkos kirim internal per kg antar kota asal dan tujuan.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingRate extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'courier_id',
        'origin_zone',
        'destination_zone',
        'rate_per_kg',
        'estimated_days',
        'is_fallback',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'rate_per_kg' => 'decimal:2',
        'is_fallback' => 'boolean',
    ];

    /**
     * Relasi ke master kurir.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * Relasi ke kota asal pengiriman (FK non-standar origin_zone).
     */
    public function originCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'origin_zone');
    }

    /**
     * Relasi ke kota tujuan pengiriman (FK non-standar destination_zone).
     */
    public function destinationCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'destination_zone');
    }
}
