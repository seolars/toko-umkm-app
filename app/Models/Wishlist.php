<?php

/**
 * Tujuan file: Model Eloquent append-only untuk tabel wishlists (favorit pembeli).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'product_id'];

    /**
     * Relasi ke pengguna pembeli.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke produk favorit.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
