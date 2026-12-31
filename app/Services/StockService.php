<?php

/**
 * Tujuan file: Service Layer untuk penyesuaian stok manual secara atomik dan pencatatan mutasi stok.
 */

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Melakukan penyesuaian stok produk atau varian secara atomik beserta log audit stock_movements.
     *
     * @param array<string, mixed> $data
     */
    public function adjustStock(Store $store, User $actor, array $data): StockMovement
    {
        return DB::transaction(function () use ($store, $actor, $data): StockMovement {
            $product = Product::where('store_id', $store->id)
                ->lockForUpdate()
                ->findOrFail($data['product_id']);

            $variant = ! empty($data['variant_id'])
                ? ProductVariant::where('product_id', $product->id)
                    ->lockForUpdate()
                    ->findOrFail($data['variant_id'])
                : null;

            $target = $variant ?? $product;
            $stockBefore = (int) $target->stock;
            $stockAfter = max(0, $stockBefore + (int) $data['qty_change']);

            $target->update(['stock' => $stockAfter]);

            return StockMovement::create([
                'store_id' => $store->id,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'type' => $data['type'],
                'qty_change' => $data['qty_change'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'notes' => $data['notes'],
                'created_by' => $actor->id,
            ]);
        });
    }
}
