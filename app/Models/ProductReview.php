<?php

/**
 * Tujuan file: Model Eloquent untuk tabel product_reviews (ulasan & rating terverifikasi).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'order_item_id',
        'user_id',
        'rating',
        'comment',
        'photo_path',
        'seller_reply',
        'replied_at',
        'is_hidden',
        'hidden_reason',
    ];

    protected $casts = [
        'rating' => 'integer',
        'replied_at' => 'datetime',
        'is_hidden' => 'boolean',
    ];

    /**
     * Relasi ke produk yang diulas.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke item pesanan terverifikasi.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * Relasi ke pembeli penulis ulasan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope hanya ulasan yang tampil untuk publik.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_hidden', false);
    }
}
