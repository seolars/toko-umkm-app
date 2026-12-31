<?php

/**
 * Tujuan file: Mengisi data voucher diskon toko UMKM (persentase dan nominal tetap)
 * termasuk satu voucher kadaluarsa untuk kebutuhan pengujian validasi checkout.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherSeeder extends Seeder
{
    /**
     * Menjalankan seeding tabel vouchers.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $stores = DB::table('stores')->where('status', 'active')->get()->keyBy('slug');

        $vouchers = [
            ['store' => 'kopi-roastery-nusantara', 'code' => 'KOPI10', 'type' => 'percentage', 'value' => 10, 'max' => 25000, 'min' => 75000, 'quota' => 100, 'active' => true, 'days_start' => -60, 'days_end' => 60],
            ['store' => 'kopi-roastery-nusantara', 'code' => 'NGOPI15K', 'type' => 'fixed_amount', 'value' => 15000, 'max' => null, 'min' => 120000, 'quota' => 50, 'active' => true, 'days_start' => -45, 'days_end' => 45],
            ['store' => 'dapur-bu-siti', 'code' => 'DAPUR15', 'type' => 'percentage', 'value' => 15, 'max' => 20000, 'min' => 60000, 'quota' => 120, 'active' => true, 'days_start' => -60, 'days_end' => 60],
            ['store' => 'dapur-bu-siti', 'code' => 'SAMBAL10K', 'type' => 'fixed_amount', 'value' => 10000, 'max' => null, 'min' => 70000, 'quota' => 80, 'active' => true, 'days_start' => -30, 'days_end' => 60],
            ['store' => 'batik-tenun-sekar', 'code' => 'BATIK10', 'type' => 'percentage', 'value' => 10, 'max' => 50000, 'min' => 150000, 'quota' => 60, 'active' => true, 'days_start' => -60, 'days_end' => 60],
            ['store' => 'batik-tenun-sekar', 'code' => 'SEKAR30K', 'type' => 'fixed_amount', 'value' => 30000, 'max' => null, 'min' => 250000, 'quota' => 40, 'active' => true, 'days_start' => -50, 'days_end' => 40],
            ['store' => 'kriya-kayu-rotan-bali', 'code' => 'KRIYA12', 'type' => 'percentage', 'value' => 12, 'max' => 35000, 'min' => 100000, 'quota' => 70, 'active' => true, 'days_start' => -60, 'days_end' => 60],
            ['store' => 'kriya-kayu-rotan-bali', 'code' => 'PROMOEXPIRED', 'type' => 'fixed_amount', 'value' => 20000, 'max' => null, 'min' => 100000, 'quota' => 20, 'active' => false, 'days_start' => -90, 'days_end' => -15],
        ];

        foreach ($vouchers as $voucher) {
            DB::table('vouchers')->insert([
                'store_id' => $stores[$voucher['store']]->id,
                'code' => $voucher['code'],
                'discount_type' => $voucher['type'],
                'value' => $voucher['value'],
                'max_discount' => $voucher['max'],
                'min_purchase' => $voucher['min'],
                'quota' => $voucher['quota'],
                'used_count' => 0,
                'start_at' => $now->copy()->addDays($voucher['days_start']),
                'end_at' => $now->copy()->addDays($voucher['days_end']),
                'is_active' => $voucher['active'],
                'created_at' => $now->copy()->addDays($voucher['days_start']),
                'updated_at' => $now->copy()->addDays($voucher['days_start']),
            ]);
        }
    }
}
