<?php

/**
 * Tujuan file: Mengisi katalog 60 produk UMKM Indonesia (15 produk per toko aktif),
 * relasi pivot category_product (1NF), galeri foto, varian 1 tingkat, dan mutasi stok awal.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Menjalankan seeding products, category_product, product_images, product_variants, dan stock_movements awal.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $stores = DB::table('stores')->where('status', 'active')->get()->keyBy('slug');
        $categories = DB::table('categories')->pluck('id', 'slug');

        $catalogByStore = [
            'kopi-roastery-nusantara' => [
                ['Kopi Arabika Gayo Natural', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 85000, 52000, 60, ['250g Biji', '250g Bubuk']],
                ['Kopi Arabika Toraja Sapan', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 92000, 58000, 48, ['250g Biji', '250g Bubuk']],
                ['Kopi Arabika Kintamani Honey', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 88000, 55000, 50, ['250g Biji', '250g Bubuk']],
                ['Kopi Robusta Temanggung Fine', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 55000, 32000, 85, ['250g Bubuk', '500g Bubuk']],
                ['Kopi Arabika Flores Bajawa', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 95000, 60000, 40, []],
                ['Kopi Arabika Malabar Wine', 'kopi-nusantara', 'kopi-minuman-lokal', 200, 125000, 78000, 22, []],
                ['Espresso House Blend Priangan', 'kopi-nusantara', 'kopi-minuman-lokal', 500, 115000, 72000, 70, ['500g Biji', '1kg Biji']],
                ['Drip Bag Kopi Nusantara Box', 'kopi-nusantara', 'kopi-minuman-lokal', 150, 65000, 39000, 95, ['Isi 5 Sachet', 'Isi 10 Sachet']],
                ['Cold Brew Concentrate Botol', 'kopi-nusantara', 'kopi-minuman-lokal', 600, 48000, 28000, 45, []],
                ['Teh Hitam Ciwidey Artisan', 'teh-minuman-herbal', 'kopi-minuman-lokal', 100, 42000, 24000, 55, []],
                ['Teh Hijau Melati Pekalongan', 'teh-minuman-herbal', 'kopi-minuman-lokal', 100, 38000, 22000, 4, []], // stok menipis
                ['Wedang Jahe Merah Instan', 'teh-minuman-herbal', 'kopi-minuman-lokal', 250, 35000, 19000, 65, []],
                ['Sirup Kopi Aren Organik', 'kopi-minuman-lokal', 'madu-hasil-hutan', 350, 52000, 30000, 35, []],
                ['Madu Hutan Sumbawa Murni', 'madu-hasil-hutan', 'pertanian-produk-segar', 400, 110000, 70000, 28, []],
                ['Biji Kopi Liberika Jambi', 'kopi-nusantara', 'kopi-minuman-lokal', 250, 78000, 48000, 0, []], // stok habis
            ],
            'dapur-bu-siti' => [
                ['Sambal Bawang Rumahan Bu Siti', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 200, 28000, 15000, 120, ['Pedas Sedang', 'Ekstra Pedas']],
                ['Sambal Cumi Asin Pete', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 220, 38000, 21000, 90, ['Pedas Sedang', 'Ekstra Pedas']],
                ['Sambal Teri Medan Renyah', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 200, 36000, 20000, 80, []],
                ['Sambal Roa Khas Manado', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 200, 45000, 26000, 65, []],
                ['Keripik Tempe Sagu Renyah', 'keripik-camilan', 'kuliner-makanan-ringan', 250, 24000, 13000, 110, ['Original', 'Daun Jeruk']],
                ['Keripik Pisang Kepok Manis', 'keripik-camilan', 'kuliner-makanan-ringan', 250, 22000, 12000, 100, ['Manis Original', 'Cokelat Lumer']],
                ['Keripik Singkong Balado Pedas', 'keripik-camilan', 'kuliner-makanan-ringan', 250, 20000, 11000, 95, []],
                ['Abon Sapi Asli Boyolali', 'kuliner-makanan-ringan', 'sambal-bumbu-dapur', 200, 58000, 35000, 45, ['Original', 'Pedas Manis']],
                ['Kering Kentang Mustofa', 'keripik-camilan', 'kuliner-makanan-ringan', 250, 35000, 19000, 75, []],
                ['Rendang Kering Kemasan Vakum', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 300, 75000, 46000, 35, []],
                ['Gudeg Kaleng Jogja Original', 'kuliner-makanan-ringan', 'kuliner-makanan-ringan', 350, 48000, 29000, 60, []],
                ['Bumbu Pecel Madiun Sangrai', 'sambal-bumbu-dapur', 'kuliner-makanan-ringan', 250, 26000, 14000, 85, []],
                ['Beras Pandan Wangi Organik', 'beras-bahan-pangan', 'pertanian-produk-segar', 1000, 32000, 21000, 50, []],
                ['Rengginang Lorjuk Gurih', 'keripik-camilan', 'kuliner-makanan-ringan', 300, 29000, 16000, 3, []], // stok menipis
                ['Kacang Mete Panggang Wonogiri', 'keripik-camilan', 'kuliner-makanan-ringan', 250, 68000, 44000, 42, []],
            ],
            'batik-tenun-sekar' => [
                ['Kemeja Batik Cap Parang', 'batik-tenun', 'fashion-wastra-nusantara', 300, 185000, 115000, 45, ['Ukuran M', 'Ukuran L', 'Ukuran XL']],
                ['Kemeja Batik Tulis Kawung', 'batik-tenun', 'fashion-wastra-nusantara', 300, 360000, 230000, 20, ['Ukuran M', 'Ukuran L', 'Ukuran XL']],
                ['Blouse Batik Sekar Jagad', 'batik-tenun', 'fashion-wastra-nusantara', 250, 165000, 102000, 40, ['Ukuran M', 'Ukuran L']],
                ['Kain Batik Tulis Sogan 2m', 'batik-tenun', 'fashion-wastra-nusantara', 400, 290000, 180000, 30, []],
                ['Outer Tenun Ikat Jepara', 'batik-tenun', 'fashion-wastra-nusantara', 350, 245000, 150000, 25, ['All Size']],
                ['Selendang Tenun Troso Premium', 'batik-tenun', 'fashion-wastra-nusantara', 200, 135000, 82000, 35, []],
                ['Rok Lilit Batik Viscose', 'batik-tenun', 'fashion-wastra-nusantara', 250, 145000, 88000, 42, []],
                ['Syal Batik Sutera Halus', 'batik-tenun', 'fashion-wastra-nusantara', 150, 120000, 72000, 50, []],
                ['Tunik Lurik Klaten Modern', 'pakaian-casual-umkm', 'fashion-wastra-nusantara', 300, 155000, 95000, 36, ['Ukuran M', 'Ukuran L']],
                ['Kaos Oversize Motif Nusantara', 'pakaian-casual-umkm', 'fashion-wastra-nusantara', 250, 98000, 56000, 70, ['Ukuran M', 'Ukuran L', 'Ukuran XL']],
                ['Totebag Kanvas Batik Etnik', 'pakaian-casual-umkm', 'kerajinan-tangan-dekorasi', 250, 75000, 42000, 60, []],
                ['Sarung Batik Santri Halus', 'batik-tenun', 'fashion-wastra-nusantara', 450, 115000, 68000, 55, []],
                ['Dress Batik Kombinasi Linen', 'batik-tenun', 'fashion-wastra-nusantara', 350, 275000, 170000, 18, ['Ukuran M', 'Ukuran L']],
                ['Udeng & Ikat Kepala Jawa', 'batik-tenun', 'fashion-wastra-nusantara', 120, 48000, 26000, 4, []], // stok menipis
                ['Dompet Kartu Kulit Batik', 'pakaian-casual-umkm', 'kerajinan-tangan-dekorasi', 100, 89000, 50000, 32, []],
            ],
            'kriya-kayu-rotan-bali' => [
                ['Keranjang Rotan Bulat Anyam', 'kriya-kayu-rotan', 'kerajinan-tangan-dekorasi', 600, 125000, 72000, 40, ['Diameter 25cm', 'Diameter 35cm']],
                ['Nampan Kayu Jati Oval 40cm', 'kriya-kayu-rotan', 'dekorasi-rumah', 700, 145000, 85000, 35, []],
                ['Talenan Kayu Jati Utuh', 'kriya-kayu-rotan', 'dekorasi-rumah', 800, 95000, 54000, 55, ['Sedang 30cm', 'Besar 40cm']],
                ['Sendok & Garpu Kayu Aren Set', 'kriya-kayu-rotan', 'dekorasi-rumah', 200, 45000, 24000, 90, []],
                ['Lampu Meja Anyaman Bambu', 'dekorasi-rumah', 'kerajinan-tangan-dekorasi', 900, 225000, 138000, 22, []],
                ['Placemat Anyaman Mendong', 'dekorasi-rumah', 'kerajinan-tangan-dekorasi', 250, 38000, 20000, 85, ['Natural', 'Hitam Kombinasi']],
                ['Vas Bunga Keramik Terakota', 'dekorasi-rumah', 'kerajinan-tangan-dekorasi', 1000, 115000, 68000, 28, []],
                ['Cermin Dinding Bingkai Rotan', 'dekorasi-rumah', 'kerajinan-tangan-dekorasi', 1200, 285000, 175000, 18, []],
                ['Kotak Tisu Kayu Ukir Bali', 'kriya-kayu-rotan', 'dekorasi-rumah', 500, 88000, 50000, 45, []],
                ['Gelas Mug Kayu Jati Rustic', 'kriya-kayu-rotan', 'dekorasi-rumah', 300, 58000, 32000, 60, []],
                ['Rak Bumbu Dinding Kayu Pinus', 'dekorasi-rumah', 'kriya-kayu-rotan', 1100, 135000, 78000, 26, []],
                ['Tas Selempang Rotan Ate Bali', 'kriya-kayu-rotan', 'fashion-wastra-nusantara', 350, 165000, 98000, 32, ['Bulat 18cm', 'Bulat 20cm']],
                ['Sabun Natural Sereh & Kelapa', 'sabun-lulur-herbal', 'perawatan-tubuh-alami', 150, 32000, 17000, 75, []],
                ['Minyak Aromaterapi Cempaka', 'minyak-atsiri-aromaterapi', 'perawatan-tubuh-alami', 100, 78000, 45000, 3, []], // stok menipis
                ['Coaster Tatakan Gelas Rotan', 'kriya-kayu-rotan', 'dekorasi-rumah', 180, 42000, 22000, 95, []],
            ],
        ];

        $counter = 1;
        foreach ($catalogByStore as $storeSlug => $products) {
            $store = $stores[$storeSlug];
            $prefix = strtoupper(substr($storeSlug, 0, 3));

            foreach ($products as $idx => $item) {
                [$name, $primaryCatSlug, $secondaryCatSlug, $weight, $sellPrice, $costPrice, $baseStock, $variants] = $item;
                $sku = sprintf('%s-%03d', $prefix, $idx + 1);
                $slug = Str::slug($name) . '-' . $counter++;
                $hasVariants = count($variants) > 0;
                $totalStock = $hasVariants ? $baseStock : $baseStock;
                $createdAt = $now->copy()->subDays(90 - ($idx % 15));

                $productId = DB::table('products')->insertGetId([
                    'store_id' => $store->id,
                    'name' => $name,
                    'slug' => $slug,
                    'sku' => $sku,
                    'description' => $name . ' diproduksi langsung oleh ' . $store->name . ' dengan kualitas terbaik khas UMKM Indonesia. Cocok untuk kebutuhan pribadi maupun oleh-oleh.',
                    'condition' => 'new',
                    'weight_grams' => $weight,
                    'sell_price' => $sellPrice,
                    'cost_price' => $costPrice,
                    'stock' => $totalStock,
                    'min_stock_threshold' => 5,
                    'min_order' => 1,
                    'has_variants' => $hasVariants,
                    'status' => 'active',
                    'rating_avg' => 0.00,
                    'total_sold' => 0,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Relasi Many-to-Many (1NF) ke category_product
                DB::table('category_product')->insert([
                    'category_id' => $categories[$primaryCatSlug],
                    'product_id' => $productId,
                    'is_primary' => true,
                    'created_at' => $createdAt,
                ]);

                if ($secondaryCatSlug !== $primaryCatSlug) {
                    DB::table('category_product')->insert([
                        'category_id' => $categories[$secondaryCatSlug],
                        'product_id' => $productId,
                        'is_primary' => false,
                        'created_at' => $createdAt,
                    ]);
                }

                // Multi-gambar placeholder (2 foto per produk)
                for ($img = 1; $img <= 2; $img++) {
                    DB::table('product_images')->insert([
                        'product_id' => $productId,
                        'image_path' => "products/{$storeSlug}/{$sku}-{$img}.jpg",
                        'is_primary' => $img === 1,
                        'sort_order' => $img,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }

                if ($hasVariants) {
                    $stockPerVariant = intdiv($baseStock, count($variants));
                    $remainder = $baseStock % count($variants);
                    $variantStockSum = 0;

                    foreach ($variants as $vIdx => $variantName) {
                        $vStock = $stockPerVariant + ($vIdx === 0 ? $remainder : 0);
                        $vSell = $sellPrice + ($vIdx * 5000);
                        $vCost = $costPrice + ($vIdx * 3000);
                        $variantStockSum += $vStock;

                        $variantId = DB::table('product_variants')->insertGetId([
                            'product_id' => $productId,
                            'name' => $variantName,
                            'sku' => $sku . '-V' . ($vIdx + 1),
                            'sell_price' => $vSell,
                            'cost_price' => $vCost,
                            'stock' => $vStock,
                            'min_stock_threshold' => 5,
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);

                        // Catat stok awal per varian
                        DB::table('stock_movements')->insert([
                            'store_id' => $store->id,
                            'product_id' => $productId,
                            'variant_id' => $variantId,
                            'type' => 'initial',
                            'qty_change' => $vStock,
                            'stock_before' => 0,
                            'stock_after' => $vStock,
                            'notes' => 'Stok awal varian saat publikasi katalog',
                            'created_by' => $store->user_id,
                            'created_at' => $createdAt,
                        ]);
                    }

                    DB::table('products')->where('id', $productId)->update(['stock' => $variantStockSum]);
                } else {
                    // Catat stok awal produk tunggal
                    DB::table('stock_movements')->insert([
                        'store_id' => $store->id,
                        'product_id' => $productId,
                        'variant_id' => null,
                        'type' => 'initial',
                        'qty_change' => $baseStock,
                        'stock_before' => 0,
                        'stock_after' => $baseStock,
                        'notes' => 'Stok awal produk saat publikasi katalog',
                        'created_by' => $store->user_id,
                        'created_at' => $createdAt,
                    ]);
                }
            }
        }
    }
}
