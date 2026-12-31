<?php

/**
 * Tujuan file: Mengisi data master awal platform TokoKita meliputi kota/zona,
 * kategori hierarkis 2 level, banner promosi, pengaturan platform, kurir, dan tarif ongkir.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    /**
     * Menjalankan seeding data master platform TokoKita.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Master kota dan zona pengiriman internal
        $cities = [
            ['province' => 'DKI Jakarta', 'name' => 'Jakarta Selatan', 'zone_code' => 'JABODETABEK'],
            ['province' => 'DKI Jakarta', 'name' => 'Jakarta Pusat', 'zone_code' => 'JABODETABEK'],
            ['province' => 'Jawa Barat', 'name' => 'Kota Bandung', 'zone_code' => 'JAWA_BARAT'],
            ['province' => 'Jawa Barat', 'name' => 'Kota Bogor', 'zone_code' => 'JABODETABEK'],
            ['province' => 'Jawa Barat', 'name' => 'Kota Bekasi', 'zone_code' => 'JABODETABEK'],
            ['province' => 'Banten', 'name' => 'Kota Tangerang', 'zone_code' => 'JABODETABEK'],
            ['province' => 'Jawa Tengah', 'name' => 'Kota Semarang', 'zone_code' => 'JAWA_TENGAH'],
            ['province' => 'Jawa Tengah', 'name' => 'Kota Surakarta (Solo)', 'zone_code' => 'JAWA_TENGAH'],
            ['province' => 'DI Yogyakarta', 'name' => 'Kota Yogyakarta', 'zone_code' => 'DIY'],
            ['province' => 'Jawa Timur', 'name' => 'Kota Surabaya', 'zone_code' => 'JAWA_TIMUR'],
            ['province' => 'Jawa Timur', 'name' => 'Kota Malang', 'zone_code' => 'JAWA_TIMUR'],
            ['province' => 'Bali', 'name' => 'Kota Denpasar', 'zone_code' => 'BALI'],
            ['province' => 'Sumatera Utara', 'name' => 'Kota Medan', 'zone_code' => 'SUMATERA'],
            ['province' => 'Sulawesi Selatan', 'name' => 'Kota Makassar', 'zone_code' => 'SULAWESI'],
            ['province' => 'Kalimantan Timur', 'name' => 'Kota Balikpapan', 'zone_code' => 'KALIMANTAN'],
        ];

        $cityRows = [];
        foreach ($cities as $city) {
            $cityRows[] = array_merge($city, [
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        DB::table('cities')->insert($cityRows);

        $cityIds = DB::table('cities')->pluck('id', 'name');

        // 2. Kategori produk global 2 tingkat (6 induk + 12 subkategori)
        $categoryTree = [
            'Kopi & Minuman Lokal' => ['Kopi Nusantara', 'Teh & Minuman Herbal'],
            'Kuliner & Makanan Ringan' => ['Keripik & Camilan', 'Sambal & Bumbu Dapur'],
            'Fashion & Wastra Nusantara' => ['Batik & Tenun', 'Pakaian Casual UMKM'],
            'Kerajinan Tangan & Dekorasi' => ['Kriya Kayu & Rotan', 'Dekorasi Rumah'],
            'Perawatan Tubuh Alami' => ['Sabun & Lulur Herbal', 'Minyak Atsiri & Aromaterapi'],
            'Pertanian & Produk Segar' => ['Beras & Bahan Pangan', 'Madu & Hasil Hutan'],
        ];

        $sortParent = 1;
        foreach ($categoryTree as $parentName => $children) {
            $parentId = DB::table('categories')->insertGetId([
                'parent_id' => null,
                'name' => $parentName,
                'slug' => Str::slug($parentName),
                'icon' => 'icons/' . Str::slug($parentName) . '.svg',
                'sort_order' => $sortParent++,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $sortChild = 1;
            foreach ($children as $childName) {
                DB::table('categories')->insert([
                    'parent_id' => $parentId,
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'icon' => null,
                    'sort_order' => $sortChild++,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 3. Banner promosi beranda
        $banners = [
            [
                'title' => 'Bangga Buatan Indonesia — Festival UMKM 2026',
                'image_path' => 'banners/festival-umkm.jpg',
                'target_url' => '/products?sort=best_selling',
                'sort_order' => 1,
            ],
            [
                'title' => 'Kopi Asli Nusantara Langsung dari Roastery Lokal',
                'image_path' => 'banners/kopi-nusantara.jpg',
                'target_url' => '/categories/kopi-minuman-lokal',
                'sort_order' => 2,
            ],
            [
                'title' => 'Koleksi Batik & Tenun Solo Pilihan Terbaik',
                'image_path' => 'banners/batik-solo.jpg',
                'target_url' => '/categories/batik-tenun',
                'sort_order' => 3,
            ],
            [
                'title' => 'Camilan Khas Daerah untuk Teman Santai Keluarga',
                'image_path' => 'banners/camilan-daerah.jpg',
                'target_url' => '/categories/kuliner-makanan-ringan',
                'sort_order' => 4,
            ],
        ];

        foreach ($banners as $banner) {
            DB::table('banners')->insert(array_merge($banner, [
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        // 4. Pengaturan global platform
        $settings = [
            [
                'key' => 'platform_fee_percent',
                'value' => '3',
                'description' => 'Persentase biaya layanan platform per transaksi selesai',
            ],
            [
                'key' => 'min_payout_amount',
                'value' => '50000',
                'description' => 'Batas minimal pengajuan pencairan dana toko (Rupiah)',
            ],
            [
                'key' => 'payment_deadline_hours',
                'value' => '24',
                'description' => 'Batas waktu pembayaran sebelum auto-cancel (Jam)',
            ],
            [
                'key' => 'escrow_bank_info',
                'value' => json_encode([
                    'bank_name' => 'BCA',
                    'account_number' => '8810234567',
                    'account_holder' => 'PT TokoKita Marketplace UMKM',
                ]),
                'description' => 'Informasi rekening escrow platform untuk transfer manual',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('platform_settings')->insert(array_merge($setting, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        // 5. Master kurir pengiriman
        $couriers = [
            ['code' => 'jne', 'name' => 'JNE Reguler'],
            ['code' => 'jnt', 'name' => 'J&T Express'],
            ['code' => 'sicepat', 'name' => 'SiCepat REG'],
            ['code' => 'pos', 'name' => 'POS Indonesia Kilat'],
        ];

        foreach ($couriers as $courier) {
            DB::table('couriers')->insert(array_merge($courier, [
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $courierRows = DB::table('couriers')->get();
        $originCities = ['Kota Bandung', 'Kota Yogyakarta', 'Kota Surakarta (Solo)', 'Kota Denpasar', 'Jakarta Selatan'];
        $baseRates = ['jne' => 11000, 'jnt' => 10500, 'sicepat' => 10000, 'pos' => 9500];

        // 6. Tarif ongkos kirim antar kota asal toko ke seluruh kota tujuan
        $shippingRates = [];
        foreach ($courierRows as $courier) {
            $base = $baseRates[$courier->code] ?? 10000;
            foreach ($originCities as $originName) {
                $originId = $cityIds[$originName];
                foreach ($cityIds as $destName => $destId) {
                    $sameCity = $originId === $destId;
                    $isOuterIsland = in_array($destName, ['Kota Medan', 'Kota Makassar', 'Kota Balikpapan'], true)
                        || $originName === 'Kota Denpasar';

                    $rate = $sameCity
                        ? $base
                        : ($isOuterIsland ? $base + 14000 : $base + 4000);

                    $shippingRates[] = [
                        'courier_id' => $courier->id,
                        'origin_zone' => $originId,
                        'destination_zone' => $destId,
                        'rate_per_kg' => $rate,
                        'estimated_days' => $sameCity ? '1-2 Hari' : ($isOuterIsland ? '3-5 Hari' : '2-3 Hari'),
                        'is_fallback' => $sameCity,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        // Insert bertahap agar query tetap ringan
        foreach (array_chunk($shippingRates, 100) as $chunk) {
            DB::table('shipping_rates')->insert($chunk);
        }
    }
}
