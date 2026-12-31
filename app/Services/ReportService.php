<?php

/**
 * Tujuan file: Service Layer penghitung data laporan PDF (RPT-01 s.d. RPT-12)
 * menggunakan Eloquent relationships untuk konsistensi angka dengan basis data TokoKita.
 */

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\PlatformDailySummary;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\StoreExpense;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Daftar metadata laporan untuk halaman pusat laporan Penjual.
     *
     * @return array<string, string>
     */
    public function sellerReportCatalog(): array
    {
        return [
            'RPT-01' => 'Ringkasan Eksekutif & KPI Bisnis Toko',
            'RPT-02' => 'Laporan Penjualan Detail',
            'RPT-03' => 'Laporan Laba Rugi Sederhana & Keuangan Toko',
            'RPT-04' => 'Laporan Performa Produk (Best-Selling & Slow-Moving)',
            'RPT-05' => 'Laporan Posisi & Valuasi Inventaris Stok',
            'RPT-06' => 'Laporan Riwayat Mutasi Stok',
            'RPT-07' => 'Laporan Status Pesanan & Tingkat Pembatalan',
            'RPT-08' => 'Laporan Pelanggan & Retensi Pembeli',
            'RPT-09' => 'Laporan Mutasi Saldo & Pencairan Dana Toko',
        ];
    }

    /**
     * Daftar metadata laporan untuk halaman pusat laporan Admin.
     *
     * @return array<string, string>
     */
    public function adminReportCatalog(): array
    {
        return [
            'RPT-10' => 'Laporan Pertumbuhan Platform & GMV',
            'RPT-11' => 'Laporan Performa & Peringkat Toko UMKM',
            'RPT-12' => 'Laporan Rekonsiliasi Pembayaran & Payout Platform',
        ];
    }

    /**
     * Membangun payload laporan PDF untuk Penjual berdasarkan kode laporan.
     *
     * @return array<string, mixed>
     */
    public function buildSellerReport(Store $store, string $code, Carbon $start, Carbon $end): array
    {
        $code = strtoupper($code);

        return match ($code) {
            'RPT-01' => $this->sellerExecutiveSummary($store, $start, $end),
            'RPT-02' => $this->sellerSalesDetail($store, $start, $end),
            'RPT-03' => $this->sellerProfitLoss($store, $start, $end),
            'RPT-04' => $this->sellerProductPerformance($store, $start, $end),
            'RPT-05' => $this->sellerStockValuation($store),
            'RPT-06' => $this->sellerStockMovements($store, $start, $end),
            'RPT-07' => $this->sellerOrderStatus($store, $start, $end),
            'RPT-08' => $this->sellerCustomerRetention($store, $start, $end),
            'RPT-09' => $this->sellerWalletReport($store, $start, $end),
            default => abort(404, 'Kode laporan penjual tidak ditemukan.'),
        };
    }

    /**
     * Membangun payload laporan PDF untuk Admin berdasarkan kode laporan.
     *
     * @return array<string, mixed>
     */
    public function buildAdminReport(string $code, Carbon $start, Carbon $end): array
    {
        $code = strtoupper($code);

        return match ($code) {
            'RPT-10' => $this->adminPlatformGrowth($start, $end),
            'RPT-11' => $this->adminStoreRanking($start, $end),
            'RPT-12' => $this->adminPaymentReconciliation($start, $end),
            default => abort(404, 'Kode laporan admin tidak ditemukan.'),
        };
    }

    /**
     * RPT-01: Ringkasan Eksekutif & KPI Bisnis Toko.
     *
     * @return array<string, mixed>
     */
    private function sellerExecutiveSummary(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $this->completedOrders($store, $start, $end);
        $grossSales = (float) $orders->sum('subtotal');
        $discountTotal = (float) $orders->sum('discount_amount');
        $netSales = $grossSales - $discountTotal;
        $orderCount = $orders->count();
        $aov = $orderCount > 0 ? $netSales / $orderCount : 0;
        $itemsSold = (int) $orders->flatMap->items->sum('qty');

        return [
            'code' => 'RPT-01',
            'title' => 'Laporan Ringkasan Eksekutif & KPI Bisnis Toko',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Omzet Kotor', 'value' => $this->rupiah($grossSales)],
                ['label' => 'Penjualan Bersih', 'value' => $this->rupiah($netSales)],
                ['label' => 'Pesanan Selesai', 'value' => number_format($orderCount, 0, ',', '.')],
                ['label' => 'Rata-rata Order (AOV)', 'value' => $this->rupiah($aov)],
                ['label' => 'Unit Terjual', 'value' => number_format($itemsSold, 0, ',', '.')],
                ['label' => 'Saldo Wallet', 'value' => $this->rupiah((float) $store->wallet_balance)],
            ],
            'columns' => ['Tanggal', 'Invoice', 'Pembeli', 'Item', 'Subtotal', 'Diskon', 'Total'],
            'rows' => $orders->map(fn (Order $o) => [
                $o->created_at?->format('d/m/Y'),
                $o->invoice_number,
                $o->buyer?->name ?? '-',
                $o->items->sum('qty'),
                $this->rupiah((float) $o->subtotal),
                $this->rupiah((float) $o->discount_amount),
                $this->rupiah((float) $o->total_amount),
            ])->all(),
        ];
    }

    /**
     * RPT-02: Laporan Penjualan Detail.
     *
     * @return array<string, mixed>
     */
    private function sellerSalesDetail(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $store->orders()
            ->with(['buyer', 'items', 'payment'])
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->latest()
            ->get();

        return [
            'code' => 'RPT-02',
            'title' => 'Laporan Penjualan Detail (Sales Report)',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Pesanan', 'value' => number_format($orders->count(), 0, ',', '.')],
                ['label' => 'Total Omzet', 'value' => $this->rupiah((float) $orders->sum('subtotal'))],
                ['label' => 'Total Diskon', 'value' => $this->rupiah((float) $orders->sum('discount_amount'))],
                ['label' => 'Total Ongkir', 'value' => $this->rupiah((float) $orders->sum('shipping_cost'))],
            ],
            'columns' => ['Invoice', 'Tanggal', 'Pembeli', 'Item', 'Subtotal', 'Ongkir', 'Total', 'Status'],
            'rows' => $orders->map(fn (Order $o) => [
                $o->invoice_number,
                $o->created_at?->format('d/m/Y'),
                $o->buyer?->name ?? '-',
                $o->items->sum('qty'),
                $this->rupiah((float) $o->subtotal),
                $this->rupiah((float) $o->shipping_cost),
                $this->rupiah((float) $o->total_amount),
                $o->status instanceof \BackedEnum ? $o->status->value : $o->status,
            ])->all(),
        ];
    }

    /**
     * RPT-03: Laporan Laba Rugi Sederhana & Keuangan Toko.
     *
     * @return array<string, mixed>
     */
    private function sellerProfitLoss(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $this->completedOrders($store, $start, $end);
        $revenue = (float) $orders->sum(fn (Order $o) => (float) $o->subtotal - (float) $o->discount_amount);
        $cogs = (float) $orders->flatMap->items->sum(fn ($item) => (float) $item->cost_price * (int) $item->qty);
        $grossProfit = $revenue - $cogs;
        $platformFees = (float) $orders->sum('platform_fee');

        $expenses = StoreExpense::where('store_id', $store->id)
            ->whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('expense_date')
            ->get();

        $totalExpenses = (float) $expenses->sum('amount');
        $netProfit = $grossProfit - $platformFees - $totalExpenses;
        $margin = $revenue > 0 ? ($netProfit / $revenue) * 100 : 0;

        return [
            'code' => 'RPT-03',
            'title' => 'Laporan Laba Rugi Sederhana & Keuangan Toko',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Pendapatan Bersih', 'value' => $this->rupiah($revenue)],
                ['label' => 'Total HPP', 'value' => $this->rupiah($cogs)],
                ['label' => 'Laba Kotor', 'value' => $this->rupiah($grossProfit)],
                ['label' => 'Komisi Platform', 'value' => $this->rupiah($platformFees)],
                ['label' => 'Biaya Operasional', 'value' => $this->rupiah($totalExpenses)],
                ['label' => 'Laba Bersih (' . number_format($margin, 1) . '%)', 'value' => $this->rupiah($netProfit)],
            ],
            'columns' => ['Tanggal', 'Kategori Biaya', 'Keterangan', 'Nominal'],
            'rows' => $expenses->map(fn (StoreExpense $e) => [
                $e->expense_date?->format('d/m/Y'),
                ucfirst($e->category),
                $e->description,
                $this->rupiah((float) $e->amount),
            ])->all(),
        ];
    }

    /**
     * RPT-04: Laporan Performa Produk.
     *
     * @return array<string, mixed>
     */
    private function sellerProductPerformance(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $this->completedOrders($store, $start, $end);
        $grouped = $orders->flatMap->items
            ->groupBy('product_id')
            ->map(function (Collection $items) {
                $first = $items->first();
                $units = (int) $items->sum('qty');
                $revenue = (float) $items->sum('line_total');
                $cogs = (float) $items->sum(fn ($i) => (float) $i->cost_price * (int) $i->qty);

                return [
                    'name' => $first->product_name,
                    'sku' => $first->sku,
                    'units' => $units,
                    'revenue' => $revenue,
                    'profit' => $revenue - $cogs,
                ];
            })
            ->sortByDesc('units')
            ->values();

        return [
            'code' => 'RPT-04',
            'title' => 'Laporan Performa Produk (Best-Selling)',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Produk Terjual', 'value' => number_format($grouped->count(), 0, ',', '.')],
                ['label' => 'Total Unit', 'value' => number_format((int) $grouped->sum('units'), 0, ',', '.')],
                ['label' => 'Total Omzet', 'value' => $this->rupiah((float) $grouped->sum('revenue'))],
                ['label' => 'Estimasi Profit', 'value' => $this->rupiah((float) $grouped->sum('profit'))],
            ],
            'columns' => ['Peringkat', 'Produk', 'SKU', 'Unit Terjual', 'Omzet', 'Est. Profit'],
            'rows' => $grouped->values()->map(fn (array $item, int $idx) => [
                $idx + 1,
                $item['name'],
                $item['sku'],
                $item['units'],
                $this->rupiah($item['revenue']),
                $this->rupiah($item['profit']),
            ])->all(),
        ];
    }

    /**
     * RPT-05: Laporan Posisi & Valuasi Inventaris Stok.
     *
     * @return array<string, mixed>
     */
    private function sellerStockValuation(Store $store): array
    {
        $products = $store->products()->with('categories')->orderBy('name')->get();
        $totalCostVal = (float) $products->sum(fn (Product $p) => (float) $p->cost_price * (int) $p->stock);
        $totalSellVal = (float) $products->sum(fn (Product $p) => (float) $p->sell_price * (int) $p->stock);
        $lowStockCount = $products->filter(fn (Product $p) => $p->stock > 0 && $p->stock <= $p->min_stock_threshold)->count();
        $outOfStock = $products->where('stock', '<=', 0)->count();

        return [
            'code' => 'RPT-05',
            'title' => 'Laporan Posisi & Valuasi Inventaris Stok',
            'subtitle' => $store->name,
            'period' => 'Posisi per ' . now()->format('d M Y'),
            'kpis' => [
                ['label' => 'Total SKU', 'value' => number_format($products->count(), 0, ',', '.')],
                ['label' => 'Stok Menipis', 'value' => number_format($lowStockCount, 0, ',', '.')],
                ['label' => 'Stok Habis', 'value' => number_format($outOfStock, 0, ',', '.')],
                ['label' => 'Valuasi HPP', 'value' => $this->rupiah($totalCostVal)],
                ['label' => 'Valuasi Jual', 'value' => $this->rupiah($totalSellVal)],
            ],
            'columns' => ['SKU', 'Produk', 'Stok', 'Min.', 'Status', 'Valuasi HPP', 'Valuasi Jual'],
            'rows' => $products->map(function (Product $p) {
                $status = $p->stock <= 0 ? 'Habis' : ($p->stock <= $p->min_stock_threshold ? 'Menipis' : 'Aman');

                return [
                    $p->sku,
                    $p->name,
                    $p->stock,
                    $p->min_stock_threshold,
                    $status,
                    $this->rupiah((float) $p->cost_price * (int) $p->stock),
                    $this->rupiah((float) $p->sell_price * (int) $p->stock),
                ];
            })->all(),
        ];
    }

    /**
     * RPT-06: Laporan Riwayat Mutasi Stok.
     *
     * @return array<string, mixed>
     */
    private function sellerStockMovements(Store $store, Carbon $start, Carbon $end): array
    {
        $movements = StockMovement::with(['product', 'variant'])
            ->where('store_id', $store->id)
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->latest('created_at')
            ->get();

        return [
            'code' => 'RPT-06',
            'title' => 'Laporan Riwayat Mutasi Stok',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Mutasi', 'value' => number_format($movements->count(), 0, ',', '.')],
                ['label' => 'Stok Masuk', 'value' => '+' . $movements->where('qty_change', '>', 0)->sum('qty_change')],
                ['label' => 'Stok Keluar', 'value' => (string) $movements->where('qty_change', '<', 0)->sum('qty_change')],
            ],
            'columns' => ['Waktu', 'Produk', 'Tipe', 'Perubahan', 'Awal', 'Akhir', 'Catatan'],
            'rows' => $movements->map(fn (StockMovement $m) => [
                $m->created_at?->format('d/m/Y H:i'),
                $m->product?->name ?? '-',
                $m->type instanceof \BackedEnum ? $m->type->value : $m->type,
                ($m->qty_change >= 0 ? '+' : '') . $m->qty_change,
                $m->stock_before,
                $m->stock_after,
                $m->notes ?? '-',
            ])->all(),
        ];
    }

    /**
     * RPT-07: Laporan Status Pesanan & Tingkat Pembatalan.
     *
     * @return array<string, mixed>
     */
    private function sellerOrderStatus(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $store->orders()
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->get();

        $total = $orders->count();
        $completed = $orders->filter(fn (Order $o) => ($o->status instanceof \BackedEnum ? $o->status->value : $o->status) === OrderStatus::Completed->value)->count();
        $cancelled = $orders->filter(fn (Order $o) => ($o->status instanceof \BackedEnum ? $o->status->value : $o->status) === OrderStatus::Cancelled->value)->count();

        $byStatus = $orders->groupBy(fn (Order $o) => $o->status instanceof \BackedEnum ? $o->status->value : $o->status);

        return [
            'code' => 'RPT-07',
            'title' => 'Laporan Status Pesanan & Tingkat Pembatalan',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Pesanan', 'value' => number_format($total, 0, ',', '.')],
                ['label' => 'Fulfillment Rate', 'value' => ($total > 0 ? number_format(($completed / $total) * 100, 1) : '0.0') . '%'],
                ['label' => 'Cancellation Rate', 'value' => ($total > 0 ? number_format(($cancelled / $total) * 100, 1) : '0.0') . '%'],
            ],
            'columns' => ['Status Pesanan', 'Jumlah Pesanan', 'Persentase', 'Total Nominal'],
            'rows' => $byStatus->map(fn (Collection $items, string $status) => [
                str_replace('_', ' ', ucfirst($status)),
                $items->count(),
                ($total > 0 ? number_format(($items->count() / $total) * 100, 1) : '0.0') . '%',
                $this->rupiah((float) $items->sum('total_amount')),
            ])->values()->all(),
        ];
    }

    /**
     * RPT-08: Laporan Pelanggan & Retensi Pembeli.
     *
     * @return array<string, mixed>
     */
    private function sellerCustomerRetention(Store $store, Carbon $start, Carbon $end): array
    {
        $orders = $this->completedOrders($store, $start, $end);
        $customers = $orders->groupBy('user_id')->map(function (Collection $items) {
            $first = $items->first();
            $freq = $items->count();

            return [
                'name' => $first->buyer?->name ?? 'Pembeli',
                'email' => $first->buyer?->email ?? '-',
                'freq' => $freq,
                'units' => (int) $items->flatMap->items->sum('qty'),
                'spend' => (float) $items->sum('total_amount'),
                'type' => $freq > 1 ? 'Repeat Buyer' : 'Pembeli Baru',
            ];
        })->sortByDesc('spend')->values();

        return [
            'code' => 'RPT-08',
            'title' => 'Laporan Pelanggan & Retensi Pembeli',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Pembeli', 'value' => number_format($customers->count(), 0, ',', '.')],
                ['label' => 'Repeat Buyer', 'value' => number_format($customers->where('freq', '>', 1)->count(), 0, ',', '.')],
                ['label' => 'Pembeli Baru', 'value' => number_format($customers->where('freq', 1)->count(), 0, ',', '.')],
            ],
            'columns' => ['Nama Pembeli', 'Email', 'Frekuensi', 'Unit', 'Total Belanja', 'Kategori'],
            'rows' => $customers->map(fn (array $c) => [
                $c['name'],
                $c['email'],
                $c['freq'],
                $c['units'],
                $this->rupiah($c['spend']),
                $c['type'],
            ])->all(),
        ];
    }

    /**
     * RPT-09: Laporan Mutasi Saldo & Pencairan Dana Toko.
     *
     * @return array<string, mixed>
     */
    private function sellerWalletReport(Store $store, Carbon $start, Carbon $end): array
    {
        $transactions = WalletTransaction::where('store_id', $store->id)
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->latest('created_at')
            ->get();

        $payoutTotal = (float) PayoutRequest::where('store_id', $store->id)
            ->where('status', 'approved')
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->sum('amount');

        return [
            'code' => 'RPT-09',
            'title' => 'Laporan Mutasi Saldo & Pencairan Dana Toko',
            'subtitle' => $store->name,
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Saldo Tersedia', 'value' => $this->rupiah((float) $store->wallet_balance)],
                ['label' => 'Total Mutasi', 'value' => number_format($transactions->count(), 0, ',', '.')],
                ['label' => 'Total Payout Disetujui', 'value' => $this->rupiah($payoutTotal)],
            ],
            'columns' => ['Tanggal', 'Tipe', 'Keterangan', 'Nominal', 'Saldo Akhir'],
            'rows' => $transactions->map(fn (WalletTransaction $t) => [
                $t->created_at?->format('d/m/Y H:i'),
                $t->type,
                $t->description,
                $this->rupiah((float) $t->amount),
                $this->rupiah((float) $t->balance_after),
            ])->all(),
        ];
    }

    /**
     * RPT-10: Laporan Pertumbuhan Platform & GMV (Admin).
     *
     * @return array<string, mixed>
     */
    private function adminPlatformGrowth(Carbon $start, Carbon $end): array
    {
        $summaries = PlatformDailySummary::whereBetween('summary_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('summary_date')
            ->get();

        return [
            'code' => 'RPT-10',
            'title' => 'Laporan Pertumbuhan Platform & GMV',
            'subtitle' => 'Admin Platform TokoKita',
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Pembeli Baru', 'value' => number_format((int) $summaries->sum('new_buyers_count'), 0, ',', '.')],
                ['label' => 'Toko Baru', 'value' => number_format((int) $summaries->sum('new_stores_count'), 0, ',', '.')],
                ['label' => 'Total GMV', 'value' => $this->rupiah((float) $summaries->sum('gmv_total'))],
                ['label' => 'Total Komisi', 'value' => $this->rupiah((float) $summaries->sum('platform_fee_total'))],
            ],
            'columns' => ['Tanggal', 'Pembeli Baru', 'Toko Baru', 'Order Selesai', 'GMV', 'Komisi Platform'],
            'rows' => $summaries->map(fn (PlatformDailySummary $s) => [
                $s->summary_date?->format('d/m/Y'),
                $s->new_buyers_count,
                $s->new_stores_count,
                $s->completed_orders_count,
                $this->rupiah((float) $s->gmv_total),
                $this->rupiah((float) $s->platform_fee_total),
            ])->all(),
        ];
    }

    /**
     * RPT-11: Laporan Performa & Peringkat Toko UMKM (Admin).
     *
     * @return array<string, mixed>
     */
    private function adminStoreRanking(Carbon $start, Carbon $end): array
    {
        $stores = Store::with(['owner', 'city'])
            ->withCount(['products', 'orders' => fn ($q) => $q->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])])
            ->withSum(['orders as total_omzet' => fn ($q) => $q->where('status', OrderStatus::Completed->value)->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])], 'total_amount')
            ->withSum(['orders as total_fee' => fn ($q) => $q->where('status', OrderStatus::Completed->value)->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])], 'platform_fee')
            ->get()
            ->sortByDesc('total_omzet')
            ->values();

        return [
            'code' => 'RPT-11',
            'title' => 'Laporan Performa & Peringkat Toko UMKM',
            'subtitle' => 'Admin Platform TokoKita',
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Toko', 'value' => number_format($stores->count(), 0, ',', '.')],
                ['label' => 'Total Omzet Toko', 'value' => $this->rupiah((float) $stores->sum('total_omzet'))],
                ['label' => 'Total Komisi', 'value' => $this->rupiah((float) $stores->sum('total_fee'))],
            ],
            'columns' => ['Peringkat', 'Nama Toko', 'Kota', 'Produk', 'Order', 'Omzet Selesai', 'Komisi'],
            'rows' => $stores->map(fn (Store $s, int $i) => [
                $i + 1,
                $s->name,
                $s->city?->name ?? $s->city_name,
                $s->products_count,
                $s->orders_count,
                $this->rupiah((float) ($s->total_omzet ?? 0)),
                $this->rupiah((float) ($s->total_fee ?? 0)),
            ])->all(),
        ];
    }

    /**
     * RPT-12: Laporan Rekonsiliasi Pembayaran & Payout Platform (Admin).
     *
     * @return array<string, mixed>
     */
    private function adminPaymentReconciliation(Carbon $start, Carbon $end): array
    {
        $payments = Payment::with('user')
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->latest()
            ->get();

        $paidTotal = (float) $payments->filter(fn (Payment $p) => ($p->status instanceof \BackedEnum ? $p->status->value : $p->status) === 'paid')->sum('grand_total');
        $payoutApproved = (float) PayoutRequest::where('status', 'approved')
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->sum('amount');

        return [
            'code' => 'RPT-12',
            'title' => 'Laporan Rekonsiliasi Pembayaran & Payout Platform',
            'subtitle' => 'Admin Platform TokoKita',
            'period' => $this->formatPeriod($start, $end),
            'kpis' => [
                ['label' => 'Total Transaksi', 'value' => number_format($payments->count(), 0, ',', '.')],
                ['label' => 'Dana Masuk (Paid)', 'value' => $this->rupiah($paidTotal)],
                ['label' => 'Payout Disetujui', 'value' => $this->rupiah($payoutApproved)],
            ],
            'columns' => ['Kode Pembayaran', 'Tanggal', 'Pembeli', 'Metode', 'Nominal', 'Status'],
            'rows' => $payments->map(fn (Payment $p) => [
                $p->payment_code,
                $p->created_at?->format('d/m/Y'),
                $p->user?->name ?? '-',
                str_replace('_', ' ', ucfirst($p->method)),
                $this->rupiah((float) $p->grand_total),
                $p->status instanceof \BackedEnum ? $p->status->value : $p->status,
            ])->all(),
        ];
    }

    /**
     * Mengambil pesanan selesai milik toko pada rentang tanggal.
     */
    private function completedOrders(Store $store, Carbon $start, Carbon $end): Collection
    {
        return $store->orders()
            ->with(['buyer', 'items'])
            ->where('status', OrderStatus::Completed->value)
            ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->latest()
            ->get();
    }

    private function formatPeriod(Carbon $start, Carbon $end): string
    {
        return $start->format('d M Y') . ' s/d ' . $end->format('d M Y');
    }

    private function rupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
