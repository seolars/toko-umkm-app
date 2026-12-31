<?php

/**
 * Tujuan file: Artisan Command `php artisan summary` untuk menghitung dan memperbarui
 * tabel summary harian (store_daily_summaries, product_daily_summaries, platform_daily_summaries)
 * secara idempoten. Dijadwalkan berjalan setiap hari pukul 01:00 dini hari.
 */

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\PayoutStatus;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\PlatformDailySummary;
use App\Models\ProductDailySummary;
use App\Models\Store;
use App\Models\StoreDailySummary;
use App\Models\StoreExpense;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GenerateDailySummaryCommand extends Command
{
    /**
     * Signature perintah Artisan.
     *
     * @var string
     */
    protected $signature = 'summary {--date= : Tanggal ringkasan (YYYY-MM-DD), default kemarin}';

    /**
     * Deskripsi perintah Artisan.
     *
     * @var string
     */
    protected $description = 'Hitung otomatis ringkasan harian toko, produk, dan platform untuk kebutuhan laporan.';

    /**
     * Menjalankan agregasi harian secara idempoten.
     */
    public function handle(): int
    {
        $date = $this->option('date')
            ? Carbon::parse((string) $this->option('date'))
            : now()->subDay();

        $dateString = $date->toDateString();
        $dayStart = $date->copy()->startOfDay();
        $dayEnd = $date->copy()->endOfDay();

        $this->info("Menghitung ringkasan harian TokoKita untuk tanggal {$dateString}...");

        $storeRows = $this->buildStoreSummaries($dateString, $dayStart, $dayEnd);
        $productRows = $this->buildProductSummaries($dateString, $dayStart, $dayEnd);
        $this->buildPlatformSummary($dateString, $dayStart, $dayEnd);

        $this->info("Selesai! store_daily_summaries: {$storeRows}, product_daily_summaries: {$productRows}, platform_daily_summaries: 1.");

        return self::SUCCESS;
    }

    /**
     * Agregasi ringkasan harian per toko UMKM (`store_daily_summaries`).
     */
    private function buildStoreSummaries(string $dateString, Carbon $dayStart, Carbon $dayEnd): int
    {
        $count = 0;

        foreach (Store::all() as $store) {
            $orders = $store->orders()
                ->with('items')
                ->whereBetween('created_at', [$dayStart, $dayEnd])
                ->get();

            $completed = $orders->filter(fn (Order $o) => $this->statusValue($o->status) === OrderStatus::Completed->value);
            $cancelled = $orders->filter(fn (Order $o) => $this->statusValue($o->status) === OrderStatus::Cancelled->value);

            $grossSales = (float) $completed->sum('subtotal');
            $discountTotal = (float) $completed->sum('discount_amount');
            $shippingTotal = (float) $completed->sum('shipping_cost');
            $netSales = $grossSales - $discountTotal;
            $cogsTotal = (float) $completed->flatMap->items->sum(fn ($item) => (float) $item->cost_price * (int) $item->qty);
            $platformFeeTotal = (float) $completed->sum('platform_fee');
            $itemsSold = (int) $completed->flatMap->items->sum('qty');
            $operatingExpenses = (float) StoreExpense::where('store_id', $store->id)
                ->whereDate('expense_date', $dateString)
                ->sum('amount');

            $grossProfit = $netSales - $cogsTotal;
            $netProfit = $grossProfit - $platformFeeTotal - $operatingExpenses;

            // Hitung pelanggan baru vs repeat buyer pada hari tersebut
            $buyerIds = $completed->pluck('user_id')->unique();
            $repeatCount = 0;
            $newCount = 0;
            foreach ($buyerIds as $buyerId) {
                $hadPrior = Order::where('store_id', $store->id)
                    ->where('user_id', $buyerId)
                    ->where('status', OrderStatus::Completed->value)
                    ->where('created_at', '<', $dayStart)
                    ->exists();
                $hadPrior ? $repeatCount++ : $newCount++;
            }

            StoreDailySummary::updateOrCreate(
                ['store_id' => $store->id, 'summary_date' => $dateString],
                [
                    'completed_orders_count' => $completed->count(),
                    'cancelled_orders_count' => $cancelled->count(),
                    'items_sold_count' => $itemsSold,
                    'gross_sales' => $grossSales,
                    'discount_total' => $discountTotal,
                    'shipping_total' => $shippingTotal,
                    'net_sales' => $netSales,
                    'cogs_total' => $cogsTotal,
                    'platform_fee_total' => $platformFeeTotal,
                    'operating_expenses_total' => $operatingExpenses,
                    'gross_profit' => $grossProfit,
                    'net_profit' => $netProfit,
                    'new_customers_count' => $newCount,
                    'repeat_customers_count' => $repeatCount,
                ]
            );
            $count++;
        }

        return $count;
    }

    /**
     * Agregasi ringkasan harian per produk atau varian (`product_daily_summaries`).
     */
    private function buildProductSummaries(string $dateString, Carbon $dayStart, Carbon $dayEnd): int
    {
        $completedOrders = Order::with('items')
            ->where('status', OrderStatus::Completed->value)
            ->whereBetween('created_at', [$dayStart, $dayEnd])
            ->get();

        $grouped = $completedOrders
            ->flatMap(fn (Order $o) => $o->items->map(fn ($item) => ['order' => $o, 'item' => $item]))
            ->groupBy(fn (array $entry) => implode(':', [
                $entry['order']->store_id,
                $entry['item']->product_id,
                $entry['item']->variant_id ?? 0,
            ]));

        foreach ($grouped as $entries) {
            $first = $entries->first();
            $storeId = (int) $first['order']->store_id;
            $productId = (int) $first['item']->product_id;
            $variantId = $first['item']->variant_id ? (int) $first['item']->variant_id : null;
            $variantKey = $variantId ?? 0;

            $ordersCount = $entries->pluck('order.id')->unique()->count();
            $unitsSold = (int) $entries->sum(fn (array $e) => (int) $e['item']->qty);
            $grossRevenue = (float) $entries->sum(fn (array $e) => (float) $e['item']->line_total);
            $cogsTotal = (float) $entries->sum(fn (array $e) => (float) $e['item']->cost_price * (int) $e['item']->qty);

            ProductDailySummary::updateOrCreate(
                [
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'variant_key' => $variantKey,
                    'summary_date' => $dateString,
                ],
                [
                    'variant_id' => $variantId,
                    'orders_count' => $ordersCount,
                    'units_sold' => $unitsSold,
                    'gross_revenue' => $grossRevenue,
                    'cogs_total' => $cogsTotal,
                    'estimated_profit' => $grossRevenue - $cogsTotal,
                ]
            );
        }

        return $grouped->count();
    }

    /**
     * Agregasi ringkasan harian tingkat platform (`platform_daily_summaries`).
     */
    private function buildPlatformSummary(string $dateString, Carbon $dayStart, Carbon $dayEnd): void
    {
        $newBuyers = User::where('role', UserRole::Buyer->value)
            ->whereBetween('created_at', [$dayStart, $dayEnd])
            ->count();
        $newStores = Store::whereBetween('created_at', [$dayStart, $dayEnd])->count();
        $activeStores = Store::where('status', StoreStatus::Active->value)->count();

        $orders = Order::whereBetween('created_at', [$dayStart, $dayEnd])->get();
        $completed = $orders->filter(fn (Order $o) => $this->statusValue($o->status) === OrderStatus::Completed->value);
        $cancelled = $orders->filter(fn (Order $o) => $this->statusValue($o->status) === OrderStatus::Cancelled->value);
        $refunded = $orders->filter(fn (Order $o) => $this->statusValue($o->status) === OrderStatus::Refunded->value);

        $paidPayments = Payment::where('status', PaymentStatus::Paid->value)
            ->whereBetween('created_at', [$dayStart, $dayEnd])
            ->get();

        $manualTotal = (float) $paidPayments->where('method', 'manual_transfer')->sum('grand_total');
        $midtransTotal = (float) $paidPayments->where('method', 'midtrans')->sum('grand_total');
        $payoutApproved = (float) PayoutRequest::where('status', PayoutStatus::Approved->value)
            ->whereBetween('processed_at', [$dayStart, $dayEnd])
            ->sum('amount');

        PlatformDailySummary::updateOrCreate(
            ['summary_date' => $dateString],
            [
                'new_buyers_count' => $newBuyers,
                'new_stores_count' => $newStores,
                'active_stores_count' => $activeStores,
                'completed_orders_count' => $completed->count(),
                'cancelled_orders_count' => $cancelled->count(),
                'gmv_total' => (float) $completed->sum('total_amount'),
                'platform_fee_total' => (float) $completed->sum('platform_fee'),
                'manual_payment_total' => $manualTotal,
                'midtrans_payment_total' => $midtransTotal,
                'payout_approved_total' => $payoutApproved,
                'refund_total' => (float) $refunded->sum('total_amount'),
            ]
        );
    }

    private function statusValue(mixed $status): string
    {
        return $status instanceof \BackedEnum ? $status->value : (string) $status;
    }
}
