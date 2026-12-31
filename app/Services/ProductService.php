<?php

/**
 * Tujuan file: Service Layer untuk logika bisnis katalog produk UMKM (slug, kategori pivot, dan galeri foto).
 */

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Membuat produk baru beserta relasi kategori pivot dan unggahan foto secara atomik.
     *
     * @param array<string, mixed> $data
     * @param array<int, int|string> $categoryIds
     * @param array<int, UploadedFile> $images
     */
    public function create(
        Store $store,
        array $data,
        array $categoryIds,
        int|string|null $primaryCategoryId = null,
        array $images = [],
    ): Product {
        $data['store_id'] = $store->id;
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));
        $data['status'] = $data['status'] ?? ProductStatus::Active;

        return DB::transaction(function () use ($data, $categoryIds, $primaryCategoryId, $images): Product {
            $product = Product::create($data);
            $this->syncCategories($product, $categoryIds, $primaryCategoryId);

            foreach ($images as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }

            return $product;
        });
    }

    /**
     * Memperbarui data produk dan sinkronisasi kategori pivot jika diberikan.
     *
     * @param array<string, mixed> $data
     * @param array<int, int|string>|null $categoryIds
     */
    public function update(
        Product $product,
        array $data,
        ?array $categoryIds = null,
        int|string|null $primaryCategoryId = null,
    ): Product {
        return DB::transaction(function () use ($product, $data, $categoryIds, $primaryCategoryId): Product {
            $product->update($data);

            if ($categoryIds !== null) {
                $this->syncCategories($product, $categoryIds, $primaryCategoryId);
            }

            return $product;
        });
    }

    /**
     * Menyinkronkan relasi Many-to-Many kategori produk beserta penanda kategori utama.
     *
     * @param array<int, int|string> $categoryIds
     */
    private function syncCategories(Product $product, array $categoryIds, int|string|null $primaryCategoryId): void
    {
        $primary = $primaryCategoryId ?? ($categoryIds[0] ?? null);
        $syncData = [];

        foreach ($categoryIds as $categoryId) {
            $syncData[$categoryId] = ['is_primary' => (int) $categoryId === (int) $primary];
        }

        $product->categories()->sync($syncData);
    }
}
