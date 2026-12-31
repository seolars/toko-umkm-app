<?php

/**
 * Tujuan file: Model Eloquent append-only untuk tabel stock_movements (log audit stok).
 */

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'store_id', 'product_id', 'variant_id', 'type', 'qty_change',
        'stock_before', 'stock_after', 'reference_type', 'reference_id',
        'notes', 'created_by',
    ];

    protected $casts = [
        'type' => StockMovementType::class,
        'qty_change' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
    ];

    /**
     * Relasi ke toko pemilik stok.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke varian produk (jika ada).
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    /**
     * Relasi ke user pelaku mutasi stok.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi polimorfik ke dokumen referensi (Order atau null).
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
