<?php

/**
 * Tujuan file: Menghitung dan mengisi tabel summary harian (store_daily_summaries,
 * product_daily_summaries, platform_daily_summaries) secara konsisten dari data transaksi aktual.
 */

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportingSummarySeeder extends Seeder
{
    /**
     * Menjalankan agregasi awal untuk ketiga tabel summary pelaporan.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Agregasi store_daily_summaries dari orders, order_items, dan store_expenses
        $storeDaily = [];

        $completedOrders = DB::table('orders')
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->get();

        $itemsByOrder = DB::table('order_items')->get()->groupBy('order_id');
        $seenBuyersPerStore = [];

        foreach ($completedOrders as $order) {
            $date = Carbon::parse($order->completed_at)->toDateString();
            $key = $order->store_id . '|' . $date;

            if (!isset($storeDaily[$key])) {
                $storeDaily[$key] = [
                    'store_id' => $order->store_id,
                    'summary_date' => $date,
                    'completed_orders_count' => 0,
                    'cancelled_orders_count' => 0,
                    'items_sold_count' => 0,
                    'gross_sales' => 0.0,
                    'discount_total' => 0.0,
                    'shipping_total' => 0.0,
                    'net_sales' => 0.0,
                    'cogs_total' => 0.0,
                    'platform_fee_total' => 0.0,
                    'operating_expenses_total' => 0.0,
                    'gross_profit' => 0.0,
                    'net_profit' => 0.0,
                    'new_customers_count' => 0,
                    'repeat_customers_count' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $items = $itemsByOrder[$order->id] ?? collect();
            $cogs = $items->sum(fn ($it) => (float) $it->cost_price * (int) $it->qty);
            $units = $items->sum(fn ($it) => (int) $it->qty);

            $storeDaily[$key]['completed_orders_count']++;
            $storeDaily[$key]['items_sold_count'] += $units;
            $storeDaily[$key]['gross_sales'] += (float) $order->subtotal;
            $storeDaily[$key]['discount_total'] += (float) $order->discount_amount;
            $storeDaily[$key]['shipping_total'] += (float) $order->shipping_cost;
            $storeDaily[$key]['net_sales'] += (float) ($order->subtotal - $order->discount_amount);
            $storeDaily[$key]['cogs_total'] += $cogs;
            $storeDaily[$key]['platform_fee_total'] += (float) $order->platform_fee;

            $buyerKey = $order->store_id . '|' . $order->user_id;
            if (isset($seenBuyersPerStore[$buyerKey])) {
                $storeDaily[$key]['repeat_customers_count']++;
            } else {
                $seenBuyersPerStore[$buyerKey] = true;
                $storeDaily[$key]['new_customers_count']++;
            }
        }

        $cancelledOrders = DB::table('orders')->where('status', 'cancelled')->get();
        foreach ($cancelledOrders as $order) {
            $date = Carbon::parse($order->created_at)->toDateString();
            $key = $order->store_id . '|' . $date;
            if (!isset($storeDaily[$key])) {
                $storeDaily[$key] = [
                    'store_id' => $order->store_id,
                    'summary_date' => $date,
                    'completed_orders_count' => 0,
                    'cancelled_orders_count' => 0,
                    'items_sold_count' => 0,
                    'gross_sales' => 0.0,
                    'discount_total' => 0.0,
                    'shipping_total' => 0.0,
                    'net_sales' => 0.0,
                    'cogs_total' => 0.0,
                    'platform_fee_total' => 0.0,
                    'operating_expenses_total' => 0.0,
                    'gross_profit' => 0.0,
                    'net_profit' => 0.0,
                    'new_customers_count' => 0,
                    'repeat_customers_count' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            $storeDaily[$key]['cancelled_orders_count']++;
        }

        $expenses = DB::table('store_expenses')->get();
        foreach ($expenses as $exp) {
            $key = $exp->store_id . '|' . $exp->expense_date;
            if (!isset($storeDaily[$key])) {
                $storeDaily[$key] = [
                    'store_id' => $exp->store_id,
                    'summary_date' => $exp->expense_date,
                    'completed_orders_count' => 0,
                    'cancelled_orders_count' => 0,
                    'items_sold_count' => 0,
                    'gross_sales' => 0.0,
                    'discount_total' => 0.0,
                    'shipping_total' => 0.0,
                    'net_sales' => 0.0,
                    'cogs_total' => 0.0,
                    'platform_fee_total' => 0.0,
                    'operating_expenses_total' => 0.0,
                    'gross_profit' => 0.0,
                    'net_profit' => 0.0,
                    'new_customers_count' => 0,
                    'repeat_customers_count' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            $storeDaily[$key]['operating_expenses_total'] += (float) $exp->amount;
        }

        foreach ($storeDaily as &$row) {
            $row['gross_profit'] = round($row['net_sales'] - $row['cogs_total'], 2);
            $row['net_profit'] = round($row['gross_profit'] - $row['platform_fee_total'] - $row['operating_expenses_total'], 2);
        }
        unset($row);

        foreach (array_chunk(array_values($storeDaily), 100) as $chunk) {
            DB::table('store_daily_summaries')->insert($chunk);
        }

        // 2. Agregasi product_daily_summaries untuk pesanan completed
        $prodDaily = [];
        foreach ($completedOrders as $order) {
            $date = Carbon::parse($order->completed_at)->toDateString();
            foreach (($itemsByOrder[$order->id] ?? []) as $it) {
                $variantKey = $it->variant_id ?? 0;
                $key = $order->store_id . '|' . $it->product_id . '|' . $variantKey . '|' . $date;

                if (!isset($prodDaily[$key])) {
                    $prodDaily[$key] = [
                        'store_id' => $order->store_id,
                        'product_id' => $it->product_id,
                        'variant_id' => $it->variant_id,
                        'variant_key' => $variantKey,
                        'summary_date' => $date,
                        'orders_count' => 0,
                        'units_sold' => 0,
                        'gross_revenue' => 0.0,
                        'cogs_total' => 0.0,
                        'estimated_profit' => 0.0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                $cogs = (float) $it->cost_price * (int) $it->qty;
                $rev = (float) $it->line_total;

                $prodDaily[$key]['orders_count']++;
                $prodDaily[$key]['units_sold'] += (int) $it->qty;
                $prodDaily[$key]['gross_revenue'] += $rev;
                $prodDaily[$key]['cogs_total'] += $cogs;
                $prodDaily[$key]['estimated_profit'] += ($rev - $cogs);
            }
        }

        foreach (array_chunk(array_values($prodDaily), 100) as $chunk) {
            DB::table('product_daily_summaries')->insert($chunk);
        }

        // 3. Agregasi platform_daily_summaries
        $platformDaily = [];
        $ensureDate = function (string $date) use (&$platformDaily, $now): void {
            if (!isset($platformDaily[$date])) {
                $platformDaily[$date] = [
                    'summary_date' => $date,
                    'new_buyers_count' => 0,
                    'new_stores_count' => 0,
                    'active_stores_count' => 0,
                    'completed_orders_count' => 0,
                    'cancelled_orders_count' => 0,
                    'gmv_total' => 0.0,
                    'platform_fee_total' => 0.0,
                    'manual_payment_total' => 0.0,
                    'midtrans_payment_total' => 0.0,
                    'payout_approved_total' => 0.0,
                    'refund_total' => 0.0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        };

        foreach (DB::table('users')->where('role', 'buyer')->get() as $u) {
            $d = Carbon::parse($u->created_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['new_buyers_count']++;
        }

        foreach (DB::table('stores')->get() as $s) {
            $d = Carbon::parse($s->created_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['new_stores_count']++;
            if ($s->status === 'active' && $s->verified_at) {
                $vd = Carbon::parse($s->verified_at)->toDateString();
                $ensureDate($vd);
                $platformDaily[$vd]['active_stores_count']++;
            }
        }

        foreach ($completedOrders as $o) {
            $d = Carbon::parse($o->completed_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['completed_orders_count']++;
            $platformDaily[$d]['gmv_total'] += (float) $o->total_amount;
            $platformDaily[$d]['platform_fee_total'] += (float) $o->platform_fee;
        }

        foreach ($cancelledOrders as $o) {
            $d = Carbon::parse($o->created_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['cancelled_orders_count']++;
        }

        foreach (DB::table('payments')->where('status', 'paid')->whereNotNull('paid_at')->get() as $p) {
            $d = Carbon::parse($p->paid_at)->toDateString();
            $ensureDate($d);
            if ($p->method === 'manual_transfer') {
                $platformDaily[$d]['manual_payment_total'] += (float) $p->grand_total;
            } else {
                $platformDaily[$d]['midtrans_payment_total'] += (float) $p->grand_total;
            }
        }

        foreach (DB::table('payout_requests')->where('status', 'approved')->whereNotNull('processed_at')->get() as $po) {
            $d = Carbon::parse($po->processed_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['payout_approved_total'] += (float) $po->amount;
        }

        foreach (DB::table('orders')->where('status', 'refunded')->get() as $ro) {
            $d = Carbon::parse($ro->updated_at)->toDateString();
            $ensureDate($d);
            $platformDaily[$d]['refund_total'] += (float) $ro->total_amount;
        }

        ksort($platformDaily);
        foreach (array_chunk(array_values($platformDaily), 100) as $chunk) {
            DB::table('platform_daily_summaries')->insert($chunk);
        }
    }
}
