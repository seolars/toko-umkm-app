<?php

/**
 * Tujuan file: Model Eloquent untuk tabel couriers sebagai master ekspedisi pengiriman.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke tarif ongkos kirim milik kurir ini.
     */
    public function shippingRates(): HasMany
    {
        return $this->hasMany(ShippingRate::class);
    }

    /**
     * Relasi ke pesanan yang dikirim menggunakan kurir ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
