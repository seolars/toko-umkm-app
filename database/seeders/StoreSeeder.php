<?php

/**
 * Tujuan file: Mengisi data toko UMKM (4 toko aktif dan 1 toko pending untuk
 * demonstrasi fitur verifikasi Admin pada UC-46).
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    /**
     * Menjalankan seeding tabel stores.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $sellers = DB::table('users')->where('role', 'seller')->pluck('id', 'email');
        $cities = DB::table('cities')->pluck('id', 'name');
        $categories = DB::table('categories')->whereNull('parent_id')->pluck('id', 'name');

        $stores = [
            [
                'email' => 'budi.kopi@tokokita.id',
                'category' => 'Kopi & Minuman Lokal',
                'name' => 'Kopi & Roastery Nusantara',
                'description' => 'Roastery kopi specialty asli dari petani Priangan, Gayo, Toraja, dan Kintamani yang disangrai segar setiap minggu.',
                'city' => 'Kota Bandung',
                'address' => 'Jl. Riau No. 112, Citarum, Bandung Wetan',
                'operating_hours' => 'Senin–Sabtu, 08.00–17.00 WIB',
                'status' => 'active',
                'bank_name' => 'BCA',
                'bank_account_number' => '2830112233',
                'bank_account_holder' => 'Budi Santoso',
                'verified_days_ago' => 108,
            ],
            [
                'email' => 'siti.dapur@tokokita.id',
                'category' => 'Kuliner & Makanan Ringan',
                'name' => 'Dapur Bu Siti',
                'description' => 'Aneka sambal rumahan, keripik tradisional, dan lauk kering khas Yogyakarta tanpa bahan pengawet.',
                'city' => 'Kota Yogyakarta',
                'address' => 'Jl. Prawirotaman No. 28, Mergangsan',
                'operating_hours' => 'Setiap Hari, 07.30–18.00 WIB',
                'status' => 'active',
                'bank_name' => 'BRI',
                'bank_account_number' => '002901234567501',
                'bank_account_holder' => 'Siti Rahmawati',
                'verified_days_ago' => 103,
            ],
            [
                'email' => 'ahmad.batik@tokokita.id',
                'category' => 'Fashion & Wastra Nusantara',
                'name' => 'Batik & Tenun Sekar',
                'description' => 'Produsen batik tulis, batik cap, dan kain tenun motif klasik maupun modern langsung dari perajin Solo.',
                'city' => 'Kota Surakarta (Solo)',
                'address' => 'Kampung Batik Laweyan Jl. Dr. Rajiman No. 54',
                'operating_hours' => 'Senin–Sabtu, 09.00–17.00 WIB',
                'status' => 'active',
                'bank_name' => 'Mandiri',
                'bank_account_number' => '1380012345678',
                'bank_account_holder' => 'Ahmad Fauzi',
                'verified_days_ago' => 98,
            ],
            [
                'email' => 'dewi.kriya@tokokita.id',
                'category' => 'Kerajinan Tangan & Dekorasi',
                'name' => 'Kriya Kayu & Rotan Bali',
                'description' => 'Kerajinan tangan dari kayu jati, bambu, dan rotan alami untuk mempercantik interior rumah dan kafe.',
                'city' => 'Kota Denpasar',
                'address' => 'Jl. Hayam Wuruk No. 89, Denpasar Timur',
                'operating_hours' => 'Senin–Sabtu, 09.00–18.00 WITA',
                'status' => 'active',
                'bank_name' => 'BNI',
                'bank_account_number' => '0456789123',
                'bank_account_holder' => 'Dewi Lestari',
                'verified_days_ago' => 93,
            ],
            [
                'email' => 'hendra.herbal@tokokita.id',
                'category' => 'Perawatan Tubuh Alami',
                'name' => 'Herbal & Sabun Alami Nusantara',
                'description' => 'Sabun batang dingin alami, lulur rempah, dan minyak atsiri dari bahan organik pilihan.',
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. Kemang Timur No. 17, Mampang Prapatan',
                'operating_hours' => 'Senin–Jumat, 09.00–17.00 WIB',
                'status' => 'pending',
                'bank_name' => 'BCA',
                'bank_account_number' => '5410998877',
                'bank_account_holder' => 'Hendra Wijaya',
                'verified_days_ago' => null,
            ],
        ];

        foreach ($stores as $store) {
            $slug = Str::slug($store['name']);
            $createdAt = $store['verified_days_ago']
                ? $now->copy()->subDays($store['verified_days_ago'] + 2)
                : $now->copy()->subDays(5);

            DB::table('stores')->insert([
                'user_id' => $sellers[$store['email']],
                'primary_category_id' => $categories[$store['category']],
                'name' => $store['name'],
                'slug' => $slug,
                'description' => $store['description'],
                'logo_path' => 'stores/logos/' . $slug . '.png',
                'banner_path' => 'stores/banners/' . $slug . '.jpg',
                'identity_doc_path' => 'stores/docs/' . $slug . '-nib.pdf',
                'city_id' => $cities[$store['city']],
                'city_name' => $store['city'],
                'address' => $store['address'],
                'operating_hours' => $store['operating_hours'],
                'status' => $store['status'],
                'is_open' => true,
                'bank_name' => $store['bank_name'],
                'bank_account_number' => $store['bank_account_number'],
                'bank_account_holder' => $store['bank_account_holder'],
                'wallet_balance' => 0.00,
                'rating_avg' => 0.00,
                'verified_at' => $store['verified_days_ago'] ? $now->copy()->subDays($store['verified_days_ago']) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
