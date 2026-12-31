<?php

/**
 * Tujuan file: Model Eloquent untuk tabel products beserta varian, galeri foto,
 * relasi Many-to-Many kategori (1NF), dan soft deletes.
 */

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'name',
        'slug',
        'sku',
        'description',
        'condition',
        'weight_grams',
        'sell_price',
        'cost_price',
        'stock',
        'min_stock_threshold',
        'min_order',
        'has_variants',
        'status',
        'moderation_note',
        'rating_avg',
        'total_sold',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'status' => ProductStatus::class,
        'sell_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'rating_avg' => 'decimal:2',
        'has_variants' => 'boolean',
        'weight_grams' => 'integer',
        'stock' => 'integer',
        'min_stock_threshold' => 'integer',
        'min_order' => 'integer',
        'total_sold' => 'integer',
    ];

    /**
     * Relasi ke toko UMKM penjual produk.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi Many-to-Many ke kategori melalui tabel pivot category_product.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withPivot('is_primary');
    }

    /**
     * Relasi ke seluruh foto galeri produk.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Relasi ke foto utama produk.
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Relasi ke varian 1 tingkat milik produk.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Relasi ke ulasan terverifikasi produk.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Relasi ke log mutasi stok produk.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Query scope pencarian produk berdasarkan nama produk.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        return $term !== ''
            ? $query->where('name', 'like', "%{$term}%")
            : $query;
    }

    /**
     * Query scope filter produk berdasarkan kategori (relasi Many-to-Many).
     */
    public function scopeInCategory(Builder $query, ?int $categoryId): Builder
    {
        return $categoryId
            ? $query->whereHas('categories', fn (Builder $q) => $q->where('categories.id', $categoryId))
            : $query;
    }

    /**
     * Query scope filter produk berdasarkan rentang harga jual.
     */
    public function scopePriceBetween(Builder $query, mixed $minPrice = null, mixed $maxPrice = null): Builder
    {
        return $query
            ->when(
                $minPrice !== null && $minPrice !== '',
                fn (Builder $q) => $q->where('sell_price', '>=', (float) $minPrice)
            )
            ->when(
                $maxPrice !== null && $maxPrice !== '',
                fn (Builder $q) => $q->where('sell_price', '<=', (float) $maxPrice)
            );
    }

    /**
     * Query scope gabungan untuk pencarian nama, filter kategori, dan rentang harga.
     *
     * @param array<string, mixed> $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $categoryId = ! empty($filters['category_id']) ? (int) $filters['category_id'] : null;

        return $query
            ->search($filters['search'] ?? null)
            ->inCategory($categoryId)
            ->priceBetween($filters['min_price'] ?? null, $filters['max_price'] ?? null);
    }
}
