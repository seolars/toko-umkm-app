<?php

/**
 * Tujuan file: Service Layer penyedia data KPI real-time dan dataset grafik Chart.js
 * untuk Dashboard Utama (Admin, Penjual UMKM, dan Pembeli) sesuai docs/02-scope-aplikasi.md.
 */

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\PayoutStatus;
use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\PlatformDailySummary;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreDailySummary;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /** Durasi cache metrik dashboard: 10 menit (600 detik). */
    public const CACHE_TTL_SECONDS = 600;

    /**
     * Membangun payload KPI dan dataset grafik Chart.js sesuai peran pengguna
     * dengan caching selama 10 menit menggunakan Cache::remember().
     *
     * @return array<string, mixed>
     */
    public function forUser(User $user, bool $forceRefresh = false): array
    {
        $cacheKey = $this->cacheKey($user);

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember(
            $cacheKey,
            self::CACHE_TTL_SECONDS,
            fn () => match ($user->role) {
                UserRole::Admin => $this->adminMetrics(),
                UserRole::Seller => $this->sellerMetrics($user),
                default => $this->buyerMetrics($user),
            }
        );
    }

    /**
     * Membersihkan cache metrik dashboard milik pengguna.
     */
    public function clearCache(User $user): void
    {
        Cache::forget($this->cacheKey($user));
    }

    /**
     * Membuat kunci cache unik berdasarkan peran dan ID pengguna.
     */
    public function cacheKey(User $user): string
    {
        $role = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;

        return "dashboard_metrics:{$role}:{$user->id}";
    }

    /**
     * Metrik dan grafik Dashboard Admin Platform (RPT-10, RPT-11, RPT-12).
     *
     * @return array<string, mixed>
     */
    private function adminMetrics(): array
    {
        $completedOrders = Order::where('status', OrderStatus::Completed->value);
        $gmvTotal = (float) $completedOrders->sum('total_amount');
        $commissionTotal = (float) $completedOrders->sum('platform_fee');
        $activeStores = Store::where('status', StoreStatus::Active->value)->count();
        $totalBuyers = User::where('role', UserRole::Buyer->value)->count();
        $pendingPayments = Payment::where('status', PaymentStatus::WaitingVerification->value)->count();
        $pendingPayouts = PayoutRequest::where('status', PayoutStatus::Pending->value)->count();

        // Tren GMV & Komisi Harian (30 hari terakhir)
        $trend = PlatformDailySummary::where('summary_date', '>=', now()->subDays(30)->toDateString())
            ->orderBy('summary_date')
            ->get();

        // Top 5 Toko UMKM berdasarkan omzet selesai (RPT-11)
        $topStores = Store::withSum(
            ['orders as omzet' => fn ($q) => $q->where('status', OrderStatus::Completed->value)],
            'total_amount'
        )
            ->orderByDesc('omzet')
            ->take(5)
            ->get();

        // Distribusi Status Pesanan Platform
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return [
            'role_label' => 'Admin Platform',
            'updated_at' => now()->format('d M Y H:i:s'),
            'kpis' => [
                ['label' => 'Total GMV Selesai', 'value' => $this->rupiah($gmvTotal)],
                ['label' => 'Total Komisi Platform', 'value' => $this->rupiah($commissionTotal)],
                ['label' => 'Toko UMKM Aktif', 'value' => number_format($activeStores, 0, ',', '.')],
                ['label' => 'Total Pembeli', 'value' => number_format($totalBuyers, 0, ',', '.')],
                ['label' => 'Pembayaran Pending', 'value' => number_format($pendingPayments, 0, ',', '.')],
                ['label' => 'Payout Menunggu', 'value' => number_format($pendingPayouts, 0, ',', '.')],
            ],
            'charts' => [
                'trend' => [
                    'type' => 'line',
                    'title' => 'Tren GMV & Komisi Harian (30 Hari)',
                    'labels' => $trend->map(fn ($s) => $s->summary_date?->format('d M'))->all(),
                    'datasets' => [
                        [
                            'label' => 'GMV (Rp)',
                            'data' => $trend->map(fn ($s) => (float) $s->gmv_total)->all(),
                            'borderColor' => '#059669',
                            'backgroundColor' => 'rgba(5, 150, 105, 0.12)',
                            'fill' => true,
                            'tension' => 0.35,
                        ],
                        [
                            'label' => 'Komisi Platform (Rp)',
                            'data' => $trend->map(fn ($s) => (float) $s->platform_fee_total)->all(),
                            'borderColor' => '#4f46e5',
                            'backgroundColor' => 'rgba(79, 70, 229, 0.10)',
                            'fill' => false,
                            'tension' => 0.35,
                        ],
                    ],
                ],
                'ranking' => [
                    'type' => 'bar',
                    'title' => 'Top 5 Toko UMKM Berdasarkan Omzet (RPT-11)',
                    'labels' => $topStores->pluck('name')->all(),
                    'datasets' => [
                        [
                            'label' => 'Omzet Selesai (Rp)',
                            'data' => $topStores->map(fn ($s) => (float) ($s->omzet ?? 0))->all(),
                            'backgroundColor' => '#059669',
                            'borderRadius' => 6,
                        ],
                    ],
                ],
                'distribution' => [
                    'type' => 'doughnut',
                    'title' => 'Distribusi Status Pesanan Platform',
                    'labels' => $statusCounts->map(fn ($r) => $this->statusLabel($r->status))->all(),
                    'datasets' => [
                        [
                            'data' => $statusCounts->map(fn ($r) => (int) $r->total)->all(),
                            'backgroundColor' => ['#059669', '#3b82f6', '#f59e0b', '#6366f1', '#ef4444', '#8b5cf6', '#14b8a6', '#64748b', '#ec4899'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Metrik dan grafik Dashboard Penjual UMKM (RPT-01, RPT-04, RPT-05, RPT-07).
     *
     * @return array<string, mixed>
     */
    private function sellerMetrics(User $user): array
    {
        $store = $user->store;
        if ($store === null) {
            return [
                'role_label' => 'Penjual UMKM (Belum Ada Toko)',
                'updated_at' => now()->format('d M Y H:i:s'),
                'kpis' => [
                    ['label' => 'Status Toko', 'value' => 'Belum Terdaftar'],
                ],
                'charts' => [],
            ];
        }

        $completedOrders = $store->orders()->where('status', OrderStatus::Completed->value);
        $grossSales = (float) $completedOrders->sum('subtotal');
        $netSales = $grossSales - (float) $completedOrders->sum('discount_amount');
        $completedCount = $completedOrders->count();
        $lowStock = Product::where('store_id', $store->id)
            ->whereColumn('stock', '<=', 'min_stock_threshold')
            ->count();

        $trend = StoreDailySummary::where('store_id', $store->id)
            ->where('summary_date', '>=', now()->subDays(30)->toDateString())
            ->orderBy('summary_date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.store_id', $store->id)
            ->where('orders.status', OrderStatus::Completed->value)
            ->select('order_items.product_name', DB::raw('SUM(order_items.qty) as units'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        $statusCounts = $store->orders()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return [
            'role_label' => 'Toko UMKM — ' . $store->name,
            'updated_at' => now()->format('d M Y H:i:s'),
            'kpis' => [
                ['label' => 'Omzet Kotor', 'value' => $this->rupiah($grossSales)],
                ['label' => 'Penjualan Bersih', 'value' => $this->rupiah($netSales)],
                ['label' => 'Pesanan Selesai', 'value' => number_format($completedCount, 0, ',', '.')],
                ['label' => 'Saldo Wallet', 'value' => $this->rupiah((float) $store->wallet_balance)],
                ['label' => 'Total Produk', 'value' => number_format($store->products()->count(), 0, ',', '.')],
                ['label' => 'Peringatan Stok Menipis', 'value' => number_format($lowStock, 0, ',', '.')],
            ],
            'charts' => [
                'trend' => [
                    'type' => 'line',
                    'title' => 'Tren Penjualan Bersih Harian (RPT-01)',
                    'labels' => $trend->map(fn ($s) => $s->summary_date?->format('d M'))->all(),
                    'datasets' => [
                        [
                            'label' => 'Penjualan Bersih (Rp)',
                            'data' => $trend->map(fn ($s) => (float) $s->net_sales)->all(),
                            'borderColor' => '#059669',
                            'backgroundColor' => 'rgba(5, 150, 105, 0.14)',
                            'fill' => true,
                            'tension' => 0.35,
                        ],
                    ],
                ],
                'ranking' => [
                    'type' => 'bar',
                    'title' => 'Top 5 Produk Terlaris (RPT-04)',
                    'labels' => $topProducts->pluck('product_name')->all(),
                    'datasets' => [
                        [
                            'label' => 'Unit Terjual',
                            'data' => $topProducts->map(fn ($p) => (int) $p->units)->all(),
                            'backgroundColor' => '#10b981',
                            'borderRadius' => 6,
                        ],
                    ],
                ],
                'distribution' => [
                    'type' => 'doughnut',
                    'title' => 'Distribusi Status Pesanan Toko (RPT-07)',
                    'labels' => $statusCounts->map(fn ($r) => $this->statusLabel($r->status))->all(),
                    'datasets' => [
                        [
                            'data' => $statusCounts->map(fn ($r) => (int) $r->total)->all(),
                            'backgroundColor' => ['#059669', '#3b82f6', '#f59e0b', '#6366f1', '#ef4444', '#8b5cf6', '#14b8a6', '#64748b'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Metrik dan grafik ringkas Dashboard Pembeli Umum.
     *
     * @return array<string, mixed>
     */
    private function buyerMetrics(User $user): array
    {
        $totalOrders = $user->orders()->count();
        $completedOrders = $user->orders()->where('status', OrderStatus::Completed->value)->count();
        $activeOrders = $user->orders()->whereIn('status', [
            OrderStatus::PendingPayment->value,
            OrderStatus::WaitingVerification->value,
            OrderStatus::Paid->value,
            OrderStatus::Processing->value,
            OrderStatus::Shipped->value,
        ])->count();

        $statusCounts = $user->orders()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return [
            'role_label' => 'Pembeli Umum',
            'updated_at' => now()->format('d M Y H:i:s'),
            'kpis' => [
                ['label' => 'Total Pesanan', 'value' => number_format($totalOrders, 0, ',', '.')],
                ['label' => 'Pesanan Berjalan', 'value' => number_format($activeOrders, 0, ',', '.')],
                ['label' => 'Pesanan Selesai', 'value' => number_format($completedOrders, 0, ',', '.')],
                ['label' => 'Item Keranjang', 'value' => number_format($user->cartItems()->sum('qty'), 0, ',', '.')],
                ['label' => 'Produk Wishlist', 'value' => number_format($user->wishlists()->count(), 0, ',', '.')],
                ['label' => 'Ulasan Ditulis', 'value' => number_format($user->reviews()->count(), 0, ',', '.')],
            ],
            'charts' => [
                'distribution' => [
                    'type' => 'doughnut',
                    'title' => 'Status Pesanan Saya',
                    'labels' => $statusCounts->map(fn ($r) => $this->statusLabel($r->status))->all(),
                    'datasets' => [
                        [
                            'data' => $statusCounts->map(fn ($r) => (int) $r->total)->all(),
                            'backgroundColor' => ['#059669', '#3b82f6', '#f59e0b', '#6366f1', '#ef4444', '#8b5cf6', '#14b8a6'],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function statusLabel(mixed $status): string
    {
        $raw = $status instanceof \BackedEnum ? $status->value : (string) $status;

        return str_replace('_', ' ', ucfirst($raw));
    }

    private function rupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
