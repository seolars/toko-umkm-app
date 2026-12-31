<?php

/**
 * Tujuan file: Mengisi 120 pesanan dummy realistis (melampaui minimal 100 pesanan)
 * dalam 90 hari terakhir beserta parent payment (termasuk split-order multi-toko),
 * snapshot order_items, riwayat status, penggunaan voucher, mutasi stok, dan kredit wallet.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderAndPaymentSeeder extends Seeder
{
    /**
     * Menjalankan seeding payments, orders, order_items, order_status_histories,
     * voucher_usages, stock_movements penjualan, dan wallet_transactions order_earning.
     */
    public function run(): void
    {
        mt_srand(2026);
        $now = Carbon::now();
        $platformFeePercent = (float) (DB::table('platform_settings')->where('key', 'platform_fee_percent')->value('value') ?? 3);

        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        $buyers = DB::table('users')->where('role', 'buyer')->orderBy('id')->get();
        $addressesByUser = DB::table('user_addresses')->where('is_default', true)->get()->keyBy('user_id');
        $stores = DB::table('stores')->where('status', 'active')->orderBy('id')->get()->values();
        $productsByStore = DB::table('products')->where('status', 'active')->get()->groupBy('store_id');
        $variantsByProduct = DB::table('product_variants')->get()->groupBy('product_id');
        $vouchersByStore = DB::table('vouchers')->where('is_active', true)->get()->groupBy('store_id');
        $couriers = DB::table('couriers')->get();

        // Distribusi tepat 120 pesanan lintas seluruh 9 status order_status
        $statusPool = array_merge(
            array_fill(0, 62, 'completed'),
            array_fill(0, 12, 'shipped'),
            array_fill(0, 10, 'processing'),
            array_fill(0, 8, 'paid'),
            array_fill(0, 6, 'waiting_verification'),
            array_fill(0, 6, 'pending_payment'),
            array_fill(0, 9, 'cancelled'),
            array_fill(0, 4, 'disputed'),
            array_fill(0, 3, 'refunded'),
        );
        shuffle($statusPool);

        $cancelReasons = [
            'Berubah pikiran dan ingin memilih produk lain',
            'Melewati batas waktu pembayaran',
            'Salah memilih alamat pengiriman',
            'Stok varian sedang habis di toko',
            'Menemukan promo lebih sesuai',
        ];

        $productSoldTotals = [];
        $storeWallets = [];
        foreach ($stores as $store) {
            $storeWallets[$store->id] = 0.0;
        }

        $orderIdx = 0;
        $paymentSeq = 1;
        $totalTarget = count($statusPool); // 120

        while ($orderIdx < $totalTarget) {
            // Sekitar 20% transaksi berupa split-order multi-toko (2 toko dalam 1 payment)
            $isSplit = ($orderIdx + 1 < $totalTarget) && ($paymentSeq % 5 === 0);
            $groupCount = $isSplit ? 2 : 1;

            $buyer = $buyers[($paymentSeq - 1) % $buyers->count()];
            $address = $addressesByUser[$buyer->id];
            $method = ($paymentSeq % 2 === 0) ? 'midtrans_snap' : 'manual_transfer';

            $primaryStatus = $statusPool[$orderIdx];
            $daysAgo = match ($primaryStatus) {
                'completed', 'refunded' => rand(5, 88),
                'shipped', 'disputed' => rand(2, 10),
                'processing', 'paid' => rand(1, 5),
                'waiting_verification', 'pending_payment' => 0,
                default => rand(3, 60),
            };
            $orderCreatedAt = $now->copy()->subDays($daysAgo)->subHours(rand(1, 10));

            $paymentStatus = match ($primaryStatus) {
                'pending_payment' => 'unpaid',
                'waiting_verification' => 'waiting_verification',
                'cancelled' => ($paymentSeq % 3 === 0) ? 'expired' : 'paid',
                default => 'paid',
            };

            $paymentCode = sprintf('PAY-%s-%04d', $orderCreatedAt->format('Ymd'), $paymentSeq);
            $paidAt = ($paymentStatus === 'paid') ? $orderCreatedAt->copy()->addHours(rand(1, 4)) : null;

            $paymentId = DB::table('payments')->insertGetId([
                'payment_code' => $paymentCode,
                'user_id' => $buyer->id,
                'method' => $method,
                'grand_total' => 0.00,
                'status' => $paymentStatus,
                'snap_token' => $method === 'midtrans_snap' ? 'snap-sandbox-' . strtolower($paymentCode) : null,
                'proof_path' => ($method === 'manual_transfer' && in_array($paymentStatus, ['waiting_verification', 'paid'], true))
                    ? 'payment-proofs/' . strtolower($paymentCode) . '.jpg'
                    : null,
                'sender_bank' => ($method === 'manual_transfer' && $paymentStatus !== 'unpaid') ? 'BCA' : null,
                'sender_name' => ($method === 'manual_transfer' && $paymentStatus !== 'unpaid') ? $buyer->name : null,
                'paid_amount' => ($paymentStatus === 'paid') ? 0.00 : null,
                'verified_by' => ($method === 'manual_transfer' && $paymentStatus === 'paid') ? $adminId : null,
                'payment_deadline' => $orderCreatedAt->copy()->addHours(24),
                'uploaded_at' => ($method === 'manual_transfer' && in_array($paymentStatus, ['waiting_verification', 'paid'], true))
                    ? $orderCreatedAt->copy()->addMinutes(45)
                    : null,
                'paid_at' => $paidAt,
                'created_at' => $orderCreatedAt,
                'updated_at' => $paidAt ?? $orderCreatedAt,
            ]);

            $grandTotal = 0.0;
            $pickedStores = $stores->shuffle()->take($groupCount)->values();

            for ($g = 0; $g < $groupCount; $g++) {
                $status = $statusPool[$orderIdx];
                $store = $pickedStores[$g];
                $storeProducts = $productsByStore[$store->id]->where('stock', '>', 0)->values();
                if ($storeProducts->isEmpty()) {
                    $storeProducts = $productsByStore[$store->id]->values();
                }

                $courier = $couriers[($orderIdx + $g) % $couriers->count()];
                $itemCount = rand(1, 3);
                $selectedProducts = $storeProducts->shuffle()->take($itemCount);

                $subtotal = 0.0;
                $totalWeight = 0;
                $itemsPayload = [];

                foreach ($selectedProducts as $product) {
                    $variant = isset($variantsByProduct[$product->id])
                        ? $variantsByProduct[$product->id]->first()
                        : null;

                    $sellPrice = (float) ($variant ? $variant->sell_price : $product->sell_price);
                    $costPrice = (float) ($variant ? $variant->cost_price : $product->cost_price);
                    $qty = rand(1, 2);
                    $lineTotal = $sellPrice * $qty;

                    $subtotal += $lineTotal;
                    $totalWeight += ((int) $product->weight_grams * $qty);

                    $itemsPayload[] = [
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'product_name' => $product->name,
                        'variant_name' => $variant?->name,
                        'sku' => $variant ? $variant->sku : $product->sku,
                        'weight_grams' => $product->weight_grams,
                        'sell_price' => $sellPrice,
                        'cost_price' => $costPrice,
                        'qty' => $qty,
                        'line_total' => $lineTotal,
                    ];
                }

                // Cek pemakaian voucher toko (~30% transaksi)
                $voucherId = null;
                $discountAmount = 0.0;
                if (($orderIdx % 3 === 0) && isset($vouchersByStore[$store->id])) {
                    $voucher = $vouchersByStore[$store->id]->first();
                    if ($voucher && $subtotal >= (float) $voucher->min_purchase) {
                        $voucherId = $voucher->id;
                        $discountAmount = $voucher->discount_type === 'percentage'
                            ? min($subtotal * ((float) $voucher->value / 100), (float) ($voucher->max_discount ?? $subtotal))
                            : min((float) $voucher->value, $subtotal);
                    }
                }

                $weightKg = max(1, (int) ceil($totalWeight / 1000));
                $shippingCost = (float) ($weightKg * 15000);
                $platformFee = ($status === 'completed')
                    ? round($subtotal * ($platformFeePercent / 100), 2)
                    : 0.00;
                $totalAmount = max(0, $subtotal - $discountAmount) + $shippingCost;
                $grandTotal += $totalAmount;

                $shippedAt = in_array($status, ['shipped', 'completed', 'disputed', 'refunded'], true)
                    ? ($paidAt ?? $orderCreatedAt)->copy()->addHours(rand(6, 24))
                    : null;
                $completedAt = ($status === 'completed')
                    ? $shippedAt->copy()->addDays(rand(2, 4))
                    : null;

                $refundStatus = match ($status) {
                    'refunded' => 'refunded',
                    'cancelled' => ($paymentStatus === 'paid') ? 'pending_refund' : 'none',
                    default => 'none',
                };

                $invoiceNumber = sprintf('INV/%s/S%d/%04d', $orderCreatedAt->format('Ymd'), $store->id, $orderIdx + 1);

                $orderId = DB::table('orders')->insertGetId([
                    'payment_id' => $paymentId,
                    'user_id' => $buyer->id,
                    'store_id' => $store->id,
                    'voucher_id' => $voucherId,
                    'courier_id' => $courier->id,
                    'invoice_number' => $invoiceNumber,
                    'shipping_address_snapshot' => json_encode([
                        'label' => $address->label,
                        'recipient_name' => $address->recipient_name,
                        'phone' => $address->phone,
                        'province' => $address->province,
                        'city_name' => $address->city_name,
                        'district' => $address->district,
                        'address_line' => $address->address_line,
                        'postal_code' => $address->postal_code,
                    ]),
                    'courier_name' => $courier->name,
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'platform_fee' => $platformFee,
                    'total_amount' => $totalAmount,
                    'buyer_note' => ($orderIdx % 4 === 0) ? 'Mohon dikemas rapi dengan bubble wrap.' : null,
                    'status' => $status,
                    'refund_status' => $refundStatus,
                    'cancel_reason' => ($status === 'cancelled') ? $cancelReasons[$orderIdx % count($cancelReasons)] : null,
                    'tracking_number' => $shippedAt ? strtoupper($courier->code) . rand(100000000, 999999999) : null,
                    'paid_at' => in_array($status, ['paid', 'processing', 'shipped', 'completed', 'disputed', 'refunded'], true) ? $paidAt : null,
                    'shipped_at' => $shippedAt,
                    'completed_at' => $completedAt,
                    'created_at' => $orderCreatedAt,
                    'updated_at' => $completedAt ?? $shippedAt ?? $paidAt ?? $orderCreatedAt,
                ]);

                // Simpan snapshot order_items & log mutasi stok
                foreach ($itemsPayload as $it) {
                    DB::table('order_items')->insert(array_merge($it, [
                        'order_id' => $orderId,
                        'created_at' => $orderCreatedAt,
                        'updated_at' => $orderCreatedAt,
                    ]));

                    if ($status === 'completed') {
                        $productSoldTotals[$it['product_id']] = ($productSoldTotals[$it['product_id']] ?? 0) + $it['qty'];
                    }

                    DB::table('stock_movements')->insert([
                        'store_id' => $store->id,
                        'product_id' => $it['product_id'],
                        'variant_id' => $it['variant_id'],
                        'type' => 'sale_reserve',
                        'qty_change' => -$it['qty'],
                        'stock_before' => 20,
                        'stock_after' => 20 - $it['qty'],
                        'reference_type' => 'App\\Models\\Order',
                        'reference_id' => $orderId,
                        'notes' => 'Pengurangan stok otomatis untuk ' . $invoiceNumber,
                        'created_by' => $buyer->id,
                        'created_at' => $orderCreatedAt,
                    ]);

                    if ($status === 'cancelled') {
                        DB::table('stock_movements')->insert([
                            'store_id' => $store->id,
                            'product_id' => $it['product_id'],
                            'variant_id' => $it['variant_id'],
                            'type' => 'cancel_restock',
                            'qty_change' => $it['qty'],
                            'stock_before' => 20 - $it['qty'],
                            'stock_after' => 20,
                            'reference_type' => 'App\\Models\\Order',
                            'reference_id' => $orderId,
                            'notes' => 'Pengembalian stok akibat pembatalan ' . $invoiceNumber,
                            'created_by' => $buyer->id,
                            'created_at' => $orderCreatedAt->copy()->addHours(2),
                        ]);
                    }
                }

                // Catat penggunaan voucher
                if ($voucherId) {
                    DB::table('voucher_usages')->insert([
                        'voucher_id' => $voucherId,
                        'user_id' => $buyer->id,
                        'order_id' => $orderId,
                        'discount_amount' => $discountAmount,
                        'used_at' => $orderCreatedAt,
                    ]);
                    DB::table('vouchers')->where('id', $voucherId)->increment('used_count');
                }

                // Riwayat perubahan status pesanan
                $timeline = [['pending_payment', 'Pesanan berhasil dibuat oleh pembeli', $buyer->id, $orderCreatedAt]];
                if ($status === 'waiting_verification') {
                    $timeline[] = ['waiting_verification', 'Bukti transfer manual diunggah', $buyer->id, $orderCreatedAt->copy()->addMinutes(45)];
                } elseif (in_array($status, ['paid', 'processing', 'shipped', 'completed', 'disputed', 'refunded'], true)) {
                    $timeline[] = ['paid', 'Pembayaran berhasil dikonfirmasi', $adminId, $paidAt];
                }
                if (in_array($status, ['processing', 'shipped', 'completed', 'disputed', 'refunded'], true)) {
                    $timeline[] = ['processing', 'Pesanan sedang dikemas oleh toko', $store->user_id, $paidAt->copy()->addHours(2)];
                }
                if (in_array($status, ['shipped', 'completed', 'disputed', 'refunded'], true)) {
                    $timeline[] = ['shipped', 'Pesanan telah diserahkan ke kurir ' . $courier->name, $store->user_id, $shippedAt];
                }
                if ($status === 'completed') {
                    $timeline[] = ['completed', 'Pembeli mengonfirmasi pesanan diterima', $buyer->id, $completedAt];
                } elseif ($status === 'disputed') {
                    $timeline[] = ['disputed', 'Pembeli mengajukan komplain/retur barang', $buyer->id, $shippedAt->copy()->addDay()];
                } elseif ($status === 'refunded') {
                    $timeline[] = ['disputed', 'Pembeli mengajukan komplain/retur barang', $buyer->id, $shippedAt->copy()->addDay()];
                    $timeline[] = ['refunded', 'Admin menyetujui pengembalian dana ke pembeli', $adminId, $shippedAt->copy()->addDays(2)];
                } elseif ($status === 'cancelled') {
                    $timeline[] = ['cancelled', 'Pesanan dibatalkan: ' . $cancelReasons[$orderIdx % count($cancelReasons)], $buyer->id, $orderCreatedAt->copy()->addHours(2)];
                }

                foreach ($timeline as [$tStatus, $tNote, $tActor, $tTime]) {
                    DB::table('order_status_histories')->insert([
                        'order_id' => $orderId,
                        'status' => $tStatus,
                        'note' => $tNote,
                        'changed_by' => $tActor,
                        'created_at' => $tTime,
                    ]);
                }

                // Kredit pendapatan bersih ke ledger wallet toko saat pesanan selesai
                if ($status === 'completed') {
                    $netEarning = round($totalAmount - $platformFee, 2);
                    $storeWallets[$store->id] += $netEarning;

                    DB::table('wallet_transactions')->insert([
                        'store_id' => $store->id,
                        'type' => 'order_earning',
                        'amount' => $netEarning,
                        'balance_after' => $storeWallets[$store->id],
                        'reference_type' => 'App\\Models\\Order',
                        'reference_id' => $orderId,
                        'description' => 'Pendapatan bersih pesanan ' . $invoiceNumber,
                        'created_at' => $completedAt,
                    ]);
                }

                $orderIdx++;
            }

            // Sinkronkan grand_total pada Parent Payment
            DB::table('payments')->where('id', $paymentId)->update([
                'grand_total' => $grandTotal,
                'paid_amount' => ($paymentStatus === 'paid') ? $grandTotal : null,
            ]);

            $paymentSeq++;
        }

        // Perbarui total_sold produk & saldo wallet sementara toko
        foreach ($productSoldTotals as $productId => $soldQty) {
            DB::table('products')->where('id', $productId)->update(['total_sold' => $soldQty]);
        }
        foreach ($storeWallets as $storeId => $balance) {
            DB::table('stores')->where('id', $storeId)->update(['wallet_balance' => round($balance, 2)]);
        }
    }
}
