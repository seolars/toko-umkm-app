<?php

/**
 * Tujuan file: Seeder utama TokoKita yang memanggil seluruh class Seeder secara
 * berurutan sesuai dependensi foreign key serta mengisi data summary pelaporan.
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder basis data TokoKita.
     */
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
            UserAndAddressSeeder::class,
            StoreSeeder::class,
            ProductCatalogSeeder::class,
            VoucherSeeder::class,
            ShoppingActivitySeeder::class,
            OrderAndPaymentSeeder::class,
            PostOrderAndFinanceSeeder::class,
            ReportingSummarySeeder::class,
        ]);
    }
}
