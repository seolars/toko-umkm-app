<?php

/**
 * Tujuan file: Mengisi data aktivitas belanja awal berupa item keranjang
 * multi-toko dan daftar wishlist untuk pembeli contoh.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShoppingActivitySeeder extends Seeder
{
    /**
     * Menjalankan seeding tabel cart_items dan wishlists.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $buyers = DB::table('users')->where('role', 'buyer')->orderBy('id')->get();
        $products = DB::table('products')->where('status', 'active')->where('stock', '>', 5)->get();
        $variantsByProduct = DB::table('product_variants')->get()->groupBy('product_id');

        if ($buyers->isEmpty() || $products->isEmpty()) {
            return;
        }

        // Isi keranjang multi-toko untuk 3 pembeli pertama
        foreach ($buyers->take(3) as $bIdx => $buyer) {
            $picked = $products->slice($bIdx * 3, 3);
            foreach ($picked as $product) {
                $variant = isset($variantsByProduct[$product->id])
                    ? $variantsByProduct[$product->id]->first()
                    : null;

                DB::table('cart_items')->insert([
                    'user_id' => $buyer->id,
                    'store_id' => $product->store_id,
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'qty' => 1,
                    'created_at' => $now->copy()->subHours(rand(2, 36)),
                    'updated_at' => $now->copy()->subHours(rand(1, 2)),
                ]);
            }
        }

        // Isi wishlist (2–3 produk favorit per pembeli untuk 10 pembeli pertama)
        $seen = [];
        foreach ($buyers->take(10) as $buyer) {
            $sample = $products->random(min(3, $products->count()));
            foreach ($sample as $product) {
                $key = $buyer->id . '-' . $product->id;
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;

                DB::table('wishlists')->insert([
                    'user_id' => $buyer->id,
                    'product_id' => $product->id,
                    'created_at' => $now->copy()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}
