<?php

/**
 * Tujuan file: Service Layer analitik perbandingan omzet antar penjual/toko UMKM
 * selama 3 bulan terakhir untuk halaman Performa Penjual Admin.
 */

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SellerPerformanceService
{
    /**
     * Warna palet batang Chart.js per toko.
     *
     * @var array<int, string>
     */
    private const PALETTE = [
        '#059669',
        '#4f46e5',
        '#f59e0b',
        '#0ea5e9',
        '#ec4899',
        '#8b5cf6',
        '#14b8a6',
        '#64748b',
    ];

    /**
     * Menghitung dataset bar chart perbandingan omzet 3 bulan terakhir dan tabel ringkasan per toko.
     *
     * @return array<string, mixed>
     */
    public function getThreeMonthPerformance(): array
    {
        $months = collect([2, 1, 0])->map(function (int $offset) {
            $date = now()->subMonths($offset);

            return [
                'key' => $date->format('Y-m'),
                'label' => $date->translatedFormat('M Y'),
                'start' => $date->copy()->startOfMonth(),
                'end' => $date->copy()->endOfMonth(),
            ];
        })->values();

        $rangeStart = $months->first()['start'];
        $rangeEnd = $months->last()['end'];

        $stores = Store::with(['owner', 'city'])
            ->orderBy('name')
            ->get();

        $orders = Order::where('status', OrderStatus::Completed->value)
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->get(['store_id', 'total_amount', 'platform_fee', 'created_at']);

        $summaryRows = $stores->map(function (Store $store) use ($orders, $months) {
            $storeOrders = $orders->where('store_id', $store->id);

            $monthlyValues = $months->mapWithKeys(function (array $m) use ($storeOrders) {
                $sum = (float) $storeOrders
                    ->filter(fn (Order $o) => $o->created_at && $o->created_at->format('Y-m') === $m['key'])
                    ->sum('total_amount');

                return [$m['key'] => $sum];
            })->all();

            return [
                'store' => $store,
                'monthly' => $monthlyValues,
                'total_omzet' => array_sum($monthlyValues),
                'total_orders' => $storeOrders->count(),
                'total_fee' => (float) $storeOrders->sum('platform_fee'),
                'rating_avg' => (float) $store->rating_avg,
            ];
        })->sortByDesc('total_omzet')->values();

        $datasets = $months->values()->map(function (array $month, int $idx) use ($summaryRows) {
            return [
                'label' => $month['label'],
                'data' => $summaryRows->map(fn (array $row) => $row['monthly'][$month['key']] ?? 0)->all(),
                'backgroundColor' => self::PALETTE[$idx % count(self::PALETTE)],
                'borderRadius' => 6,
            ];
        })->all();

        $totalOmzetAll = (float) $summaryRows->sum('total_omzet');
        $totalOrdersAll = (int) $summaryRows->sum('total_orders');
        $totalFeeAll = (float) $summaryRows->sum('total_fee');

        return [
            'months' => $months->map(fn (array $m) => ['key' => $m['key'], 'label' => $m['label']])->all(),
            'kpis' => [
                'total_stores' => $stores->count(),
                'total_omzet' => $totalOmzetAll,
                'total_orders' => $totalOrdersAll,
                'total_fee' => $totalFeeAll,
            ],
            'chart' => [
                'labels' => $summaryRows->map(fn (array $row) => $row['store']->name)->all(),
                'datasets' => $datasets,
            ],
            'rows' => $summaryRows,
        ];
    }
}
