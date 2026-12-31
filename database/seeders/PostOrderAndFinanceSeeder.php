<?php

/**
 * Tujuan file: Mengisi data pasca-pesanan dan keuangan toko berupa komplain/retur,
 * ulasan terverifikasi beserta rating rata-rata, pengeluaran operasional toko,
 * pengajuan payout, audit log, dan notifikasi in-app.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostOrderAndFinanceSeeder extends Seeder
{
    /**
     * Menjalankan seeding complaints, complaint_messages, product_reviews,
     * store_expenses, payout_requests, audit_logs, dan notifications.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        $stores = DB::table('stores')->where('status', 'active')->get()->keyBy('id');

        // 1. Komplain untuk seluruh pesanan berstatus disputed dan refunded
        $complaintOrders = DB::table('orders')
            ->whereIn('status', ['disputed', 'refunded'])
            ->get();

        $categories = ['damaged', 'mismatch', 'missing_item'];
        foreach ($complaintOrders as $idx => $order) {
            $store = $stores[$order->store_id];
            $isRefunded = $order->status === 'refunded';
            $compStatus = $isRefunded
                ? 'resolved_refund'
                : ($idx % 2 === 0 ? 'open' : 'escalated_to_admin');

            $complaintId = DB::table('complaints')->insertGetId([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'store_id' => $order->store_id,
                'category' => $categories[$idx % count($categories)],
                'description' => 'Produk diterima dalam kondisi kemasan penyok dan terdapat item yang perlu dicek ulang oleh pihak toko.',
                'desired_solution' => $isRefunded ? 'refund' : 'resend',
                'evidence_path' => 'complaints/bukti-' . $order->id . '.jpg',
                'status' => $compStatus,
                'seller_response' => $compStatus !== 'open'
                    ? 'Kami telah mengecek rekaman pengemasan dan siap berkoordinasi dengan admin untuk penyelesaian.'
                    : null,
                'resolved_by' => $isRefunded ? $adminId : null,
                'resolution_note' => $isRefunded ? 'Bukti valid, pengembalian dana penuh disetujui untuk pembeli.' : null,
                'resolved_at' => $isRefunded ? $now->copy()->subDays(rand(1, 5)) : null,
                'created_at' => $order->updated_at,
                'updated_at' => $order->updated_at,
            ]);

            DB::table('complaint_messages')->insert([
                [
                    'complaint_id' => $complaintId,
                    'sender_id' => $order->user_id,
                    'message' => 'Halo, saya lampirkan foto bukti kendala pada pesanan ini. Mohon bantuannya.',
                    'created_at' => $order->updated_at,
                ],
                [
                    'complaint_id' => $complaintId,
                    'sender_id' => $store->user_id,
                    'message' => 'Baik Kak, kami sedang memeriksa nomor resi dan foto pengemasan dari gudang kami.',
                    'created_at' => Carbon::parse($order->updated_at)->addHours(2),
                ],
            ]);
        }

        // 2. Ulasan & rating terverifikasi untuk pesanan completed
        $completedItems = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('order_items.*', 'orders.user_id', 'orders.store_id', 'orders.completed_at')
            ->take(70)
            ->get();

        $reviewComments = [
            5 => [
                'Kualitas produk sangat memuaskan, pengemasan rapi, dan pengiriman cepat. Pasti langganan!',
                'Produk asli UMKM berkualitas tinggi, sesuai deskripsi dan harga bersahabat.',
            ],
            4 => [
                'Barang bagus dan sesuai pesanan, hanya saja pengiriman agak lama sehari.',
                'Cukup puas dengan rasa dan kualitasnya, recommended untuk dicoba.',
            ],
            3 => [
                'Produk standar sesuai harga, pengemasan bisa lebih ditingkatkan lagi.',
            ],
        ];

        $ratingPool = [5, 5, 5, 4, 4, 5, 4, 5, 3, 5];
        foreach ($completedItems as $i => $item) {
            $rating = $ratingPool[$i % count($ratingPool)];
            $commentList = $reviewComments[$rating] ?? ['Produk sangat bagus dan sesuai harapan.'];
            $comment = $commentList[$i % count($commentList)];
            $reviewedAt = Carbon::parse($item->completed_at)->addDays(rand(1, 3));
            $hasReply = ($i % 2 === 0);

            DB::table('product_reviews')->insert([
                'product_id' => $item->product_id,
                'order_item_id' => $item->id,
                'user_id' => $item->user_id,
                'rating' => $rating,
                'comment' => $comment,
                'photo_path' => ($i % 5 === 0) ? 'reviews/review-' . $item->id . '.jpg' : null,
                'seller_reply' => $hasReply ? 'Terima kasih banyak atas ulasan dan kepercayaannya! Ditunggu pesanan berikutnya.' : null,
                'replied_at' => $hasReply ? $reviewedAt->copy()->addHours(6) : null,
                'is_hidden' => false,
                'created_at' => $reviewedAt,
                'updated_at' => $hasReply ? $reviewedAt->copy()->addHours(6) : $reviewedAt,
            ]);
        }

        // Hitung ulang rating rata-rata produk dan toko
        $productRatings = DB::table('product_reviews')
            ->where('is_hidden', false)
            ->selectRaw('product_id, ROUND(AVG(rating), 2) as avg_rating')
            ->groupBy('product_id')
            ->get();

        foreach ($productRatings as $pr) {
            DB::table('products')->where('id', $pr->product_id)->update(['rating_avg' => $pr->avg_rating]);
        }

        $storeRatings = DB::table('products')
            ->where('rating_avg', '>', 0)
            ->selectRaw('store_id, ROUND(AVG(rating_avg), 2) as avg_rating')
            ->groupBy('store_id')
            ->get();

        foreach ($storeRatings as $sr) {
            DB::table('stores')->where('id', $sr->store_id)->update(['rating_avg' => $sr->avg_rating]);
        }

        // 3. Pengeluaran operasional toko (32 catatan tersebar 90 hari terakhir untuk RPT-03)
        $expenseTemplates = [
            ['packaging', 180000, 'Pembelian kardus packing, lakban, dan bubble wrap'],
            ['raw_material', 650000, 'Belanja bahan baku produksi bulanan'],
            ['marketing', 250000, 'Promosi media sosial dan desain katalog'],
            ['utility', 145000, 'Tagihan listrik dan paket internet operasional toko'],
            ['packaging', 120000, 'Cetak stiker label pengiriman dan kartu ucapan'],
            ['raw_material', 480000, 'Restock kemasan standing pouch & botol kaca'],
            ['marketing', 150000, 'Biaya foto produk katalog UMKM'],
            ['other', 95000, 'Biaya transportasi kirim paket ke agen ekspedisi'],
        ];

        foreach ($stores as $store) {
            foreach ($expenseTemplates as $eIdx => [$cat, $amount, $desc]) {
                $expDate = $now->copy()->subDays(($eIdx + 1) * 10);
                DB::table('store_expenses')->insert([
                    'store_id' => $store->id,
                    'expense_date' => $expDate->toDateString(),
                    'category' => $cat,
                    'amount' => $amount,
                    'description' => $desc . ' (' . $store->name . ')',
                    'receipt_path' => 'expenses/nota-' . $store->id . '-' . ($eIdx + 1) . '.jpg',
                    'created_at' => $expDate,
                    'updated_at' => $expDate,
                ]);
            }
        }

        // 4. Pengajuan pencairan dana (payout_requests) untuk setiap toko aktif
        foreach ($stores as $sIdx => $store) {
            $currentBalance = (float) $store->wallet_balance;
            if ($currentBalance < 200000) {
                continue;
            }

            // Payout 1: Disetujui & selesai ditransfer
            $approvedAmount = round($currentBalance * 0.4, -3);
            $newBalance = $currentBalance - $approvedAmount;
            $reqDate = $now->copy()->subDays(20 + $sIdx * 3);
            $procDate = $reqDate->copy()->addDay();

            $payoutId = DB::table('payout_requests')->insertGetId([
                'store_id' => $store->id,
                'amount' => $approvedAmount,
                'bank_snapshot' => json_encode([
                    'bank_name' => $store->bank_name,
                    'account_number' => $store->bank_account_number,
                    'account_holder' => $store->bank_account_holder,
                ]),
                'status' => 'approved',
                'notes' => 'Pencairan hasil penjualan periode berjalan',
                'transfer_proof_path' => 'payout-proofs/payout-' . $store->id . '-1.jpg',
                'processed_by' => $adminId,
                'processed_at' => $procDate,
                'created_at' => $reqDate,
                'updated_at' => $procDate,
            ]);

            DB::table('wallet_transactions')->insert([
                [
                    'store_id' => $store->id,
                    'type' => 'payout_hold',
                    'amount' => -$approvedAmount,
                    'balance_after' => $newBalance,
                    'reference_type' => 'App\\Models\\PayoutRequest',
                    'reference_id' => $payoutId,
                    'description' => 'Penahanan saldo untuk pengajuan payout #' . $payoutId,
                    'created_at' => $reqDate,
                ],
                [
                    'store_id' => $store->id,
                    'type' => 'payout_completed',
                    'amount' => 0.00,
                    'balance_after' => $newBalance,
                    'reference_type' => 'App\\Models\\PayoutRequest',
                    'reference_id' => $payoutId,
                    'description' => 'Pencairan dana berhasil ditransfer ke ' . $store->bank_name,
                    'created_at' => $procDate,
                ],
            ]);

            $currentBalance = $newBalance;

            // Payout 2: Pending untuk 2 toko pertama
            if ($sIdx < 2 && $currentBalance > 150000) {
                $pendingAmount = round($currentBalance * 0.25, -3);
                $currentBalance -= $pendingAmount;
                $pendingDate = $now->copy()->subDays(2);

                $pendingId = DB::table('payout_requests')->insertGetId([
                    'store_id' => $store->id,
                    'amount' => $pendingAmount,
                    'bank_snapshot' => json_encode([
                        'bank_name' => $store->bank_name,
                        'account_number' => $store->bank_account_number,
                        'account_holder' => $store->bank_account_holder,
                    ]),
                    'status' => 'pending',
                    'notes' => 'Pengajuan tarik saldo mingguan',
                    'created_at' => $pendingDate,
                    'updated_at' => $pendingDate,
                ]);

                DB::table('wallet_transactions')->insert([
                    'store_id' => $store->id,
                    'type' => 'payout_hold',
                    'amount' => -$pendingAmount,
                    'balance_after' => $currentBalance,
                    'reference_type' => 'App\\Models\\PayoutRequest',
                    'reference_id' => $pendingId,
                    'description' => 'Penahanan saldo untuk pengajuan payout #' . $pendingId,
                    'created_at' => $pendingDate,
                ]);
            }

            DB::table('stores')->where('id', $store->id)->update(['wallet_balance' => round($currentBalance, 2)]);
        }

        // 5. Audit log aktivitas krusial
        foreach ($stores as $store) {
            DB::table('audit_logs')->insert([
                'user_id' => $adminId,
                'action' => 'store.approved',
                'auditable_type' => 'App\\Models\\Store',
                'auditable_id' => $store->id,
                'old_values' => json_encode(['status' => 'pending']),
                'new_values' => json_encode(['status' => 'active']),
                'ip_address' => '127.0.0.1',
                'created_at' => $store->verified_at ?? $now->copy()->subDays(90),
            ]);
        }

        $approvedPayouts = DB::table('payout_requests')->where('status', 'approved')->get();
        foreach ($approvedPayouts as $p) {
            DB::table('audit_logs')->insert([
                'user_id' => $adminId,
                'action' => 'payout.approved',
                'auditable_type' => 'App\\Models\\PayoutRequest',
                'auditable_id' => $p->id,
                'old_values' => json_encode(['status' => 'pending']),
                'new_values' => json_encode(['status' => 'approved']),
                'ip_address' => '127.0.0.1',
                'created_at' => $p->processed_at,
            ]);
        }

        // 6. Notifikasi in-app contoh
        $pendingStore = DB::table('stores')->where('status', 'pending')->first();
        if ($pendingStore && $adminId) {
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\TokoKitaNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $adminId,
                'data' => json_encode([
                    'title' => 'Pengajuan Toko UMKM Baru',
                    'message' => $pendingStore->name . ' menunggu verifikasi admin.',
                    'url' => '/admin/stores/' . $pendingStore->id,
                ]),
                'read_at' => null,
                'created_at' => $now->copy()->subDays(5),
                'updated_at' => $now->copy()->subDays(5),
            ]);
        }

        foreach ($stores->take(2) as $store) {
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\TokoKitaNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $store->user_id,
                'data' => json_encode([
                    'title' => 'Peringatan Stok Menipis',
                    'message' => 'Terdapat produk di toko Anda dengan stok di bawah batas minimum.',
                    'url' => '/seller/reports/inventory?stock_status=low',
                ]),
                'read_at' => null,
                'created_at' => $now->copy()->subHours(12),
                'updated_at' => $now->copy()->subHours(12),
            ]);
        }
    }
}
