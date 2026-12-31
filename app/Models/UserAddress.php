<?php

/**
 * Tujuan file: Model Eloquent untuk tabel user_addresses (multi-alamat pengiriman pembeli).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'label', 'recipient_name', 'phone', 'province',
        'city_id', 'city_name', 'district', 'address_line', 'postal_code', 'is_default',
    ];

    protected $casts = ['is_default' => 'boolean'];

    /**
     * Relasi ke pengguna pemilik alamat.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke master kota pengiriman.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
