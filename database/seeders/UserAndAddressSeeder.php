<?php

/**
 * Tujuan file: Mengisi data pengguna dummy (1 admin, 5 pemilik toko UMKM, dan
 * 15 pembeli umum Indonesia) beserta daftar alamat pengiriman pembeli.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndAddressSeeder extends Seeder
{
    /**
     * Menjalankan seeding tabel users dan user_addresses.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $defaultPassword = Hash::make('password');

        // 1. Akun Admin Platform
        DB::table('users')->insert([
            'name' => 'Admin TokoKita',
            'email' => 'admin@tokokita.id',
            'phone' => '081100000001',
            'password' => $defaultPassword,
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => $now->copy()->subDays(120),
            'created_at' => $now->copy()->subDays(120),
            'updated_at' => $now->copy()->subDays(120),
        ]);

        // 2. Lima akun Pemilik Toko UMKM (seller)
        $sellers = [
            ['name' => 'Budi Santoso', 'email' => 'budi.kopi@tokokita.id', 'phone' => '081220001001', 'days' => 110],
            ['name' => 'Siti Rahmawati', 'email' => 'siti.dapur@tokokita.id', 'phone' => '081220001002', 'days' => 105],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad.batik@tokokita.id', 'phone' => '081220001003', 'days' => 100],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.kriya@tokokita.id', 'phone' => '081220001004', 'days' => 95],
            ['name' => 'Hendra Wijaya', 'email' => 'hendra.herbal@tokokita.id', 'phone' => '081220001005', 'days' => 10],
        ];

        foreach ($sellers as $seller) {
            DB::table('users')->insert([
                'name' => $seller['name'],
                'email' => $seller['email'],
                'phone' => $seller['phone'],
                'password' => $defaultPassword,
                'role' => 'seller',
                'is_active' => true,
                'email_verified_at' => $now->copy()->subDays($seller['days']),
                'created_at' => $now->copy()->subDays($seller['days']),
                'updated_at' => $now->copy()->subDays($seller['days']),
            ]);
        }

        // 3. Lima belas akun Pembeli Umum (buyer) dengan nama Indonesia realistis
        $buyers = [
            ['name' => 'Rina Kartika', 'email' => 'rina.kartika@mail.id', 'phone' => '081330002001', 'city' => 'Jakarta Selatan', 'district' => 'Kebayoran Baru', 'street' => 'Jl. Panglima Polim Raya No. 45', 'zip' => '12160', 'days' => 92],
            ['name' => 'Agus Pratama', 'email' => 'agus.pratama@mail.id', 'phone' => '081330002002', 'city' => 'Kota Bandung', 'district' => 'Coblong', 'street' => 'Jl. Dago Asri No. 12', 'zip' => '40135', 'days' => 88],
            ['name' => 'Nadia Putri', 'email' => 'nadia.putri@mail.id', 'phone' => '081330002003', 'city' => 'Kota Yogyakarta', 'district' => 'Gondokusuman', 'street' => 'Jl. Affandi No. 78', 'zip' => '55221', 'days' => 85],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@mail.id', 'phone' => '081330002004', 'city' => 'Kota Surabaya', 'district' => 'Tegalsari', 'street' => 'Jl. Basuki Rahmat No. 19', 'zip' => '60261', 'days' => 82],
            ['name' => 'Maya Sari', 'email' => 'maya.sari@mail.id', 'phone' => '081330002005', 'city' => 'Kota Semarang', 'district' => 'Candisari', 'street' => 'Jl. Sisingamangaraja No. 33', 'zip' => '50257', 'days' => 78],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@mail.id', 'phone' => '081330002006', 'city' => 'Kota Bekasi', 'district' => 'Bekasi Barat', 'street' => 'Perum Harapan Indah Blok C4 No. 8', 'zip' => '17131', 'days' => 75],
            ['name' => 'Intan Permata', 'email' => 'intan.permata@mail.id', 'phone' => '081330002007', 'city' => 'Kota Tangerang', 'district' => 'Karawaci', 'street' => 'Jl. Imam Bonjol No. 27', 'zip' => '15115', 'days' => 72],
            ['name' => 'Doni Saputra', 'email' => 'doni.saputra@mail.id', 'phone' => '081330002008', 'city' => 'Kota Malang', 'district' => 'Lowokwaru', 'street' => 'Jl. Soekarno Hatta No. 104', 'zip' => '65141', 'days' => 68],
            ['name' => 'Tri Wahyuni', 'email' => 'tri.wahyuni@mail.id', 'phone' => '081330002009', 'city' => 'Kota Surakarta (Solo)', 'district' => 'Laweyan', 'street' => 'Jl. Slamet Riyadi No. 210', 'zip' => '57142', 'days' => 64],
            ['name' => 'Yoga Mahendra', 'email' => 'yoga.mahendra@mail.id', 'phone' => '081330002010', 'city' => 'Kota Denpasar', 'district' => 'Denpasar Barat', 'street' => 'Jl. Teuku Umar No. 55', 'zip' => '80114', 'days' => 58],
            ['name' => 'Laila Husna', 'email' => 'laila.husna@mail.id', 'phone' => '081330002011', 'city' => 'Kota Medan', 'district' => 'Medan Baru', 'street' => 'Jl. Dr. Mansyur No. 16', 'zip' => '20154', 'days' => 52],
            ['name' => 'Bayu Setiawan', 'email' => 'bayu.setiawan@mail.id', 'phone' => '081330002012', 'city' => 'Kota Makassar', 'district' => 'Panakkukang', 'street' => 'Jl. Pengayoman No. 9', 'zip' => '90231', 'days' => 45],
            ['name' => 'Putri Amelia', 'email' => 'putri.amelia@mail.id', 'phone' => '081330002013', 'city' => 'Kota Balikpapan', 'district' => 'Balikpapan Kota', 'street' => 'Jl. Jend. Sudirman No. 81', 'zip' => '76112', 'days' => 38],
            ['name' => 'Eko Prasetyo', 'email' => 'eko.prasetyo@mail.id', 'phone' => '081330002014', 'city' => 'Kota Bogor', 'district' => 'Bogor Tengah', 'street' => 'Jl. Pajajaran No. 62', 'zip' => '16143', 'days' => 28],
            ['name' => 'Citra Kirana', 'email' => 'citra.kirana@mail.id', 'phone' => '081330002015', 'city' => 'Jakarta Pusat', 'district' => 'Menteng', 'street' => 'Jl. Cut Meutia No. 14', 'zip' => '10310', 'days' => 18],
        ];

        $cities = DB::table('cities')->get()->keyBy('name');

        foreach ($buyers as $index => $buyer) {
            $createdAt = $now->copy()->subDays($buyer['days']);
            $userId = DB::table('users')->insertGetId([
                'name' => $buyer['name'],
                'email' => $buyer['email'],
                'phone' => $buyer['phone'],
                'password' => $defaultPassword,
                'role' => 'buyer',
                'is_active' => true,
                'email_verified_at' => $createdAt,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $city = $cities[$buyer['city']];

            // Alamat utama
            DB::table('user_addresses')->insert([
                'user_id' => $userId,
                'label' => 'Rumah',
                'recipient_name' => $buyer['name'],
                'phone' => $buyer['phone'],
                'province' => $city->province,
                'city_id' => $city->id,
                'city_name' => $city->name,
                'district' => $buyer['district'],
                'address_line' => $buyer['street'],
                'postal_code' => $buyer['zip'],
                'is_default' => true,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Alamat sekunder untuk 5 pembeli pertama
            if ($index < 5) {
                DB::table('user_addresses')->insert([
                    'user_id' => $userId,
                    'label' => 'Kantor',
                    'recipient_name' => $buyer['name'],
                    'phone' => $buyer['phone'],
                    'province' => $city->province,
                    'city_id' => $city->id,
                    'city_name' => $city->name,
                    'district' => $buyer['district'],
                    'address_line' => 'Gedung Graha Niaga Lt. 3, ' . $buyer['street'],
                    'postal_code' => $buyer['zip'],
                    'is_default' => false,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
