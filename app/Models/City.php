<?php

/**
 * Tujuan file: Model Eloquent untuk tabel cities sebagai master kota/kabupaten
 * dan kode zona pengiriman internal TokoKita.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'province',
        'name',
        'zone_code',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke alamat pengiriman pembeli.
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * Relasi ke toko UMKM yang berlokasi di kota ini.
     */
    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }
}
