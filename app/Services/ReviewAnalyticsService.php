<?php

/**
 * Tujuan file: Service Layer analitik rating ulasan produk dan moderasi ulasan untuk Admin.
 */

namespace App\Services;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ReviewAnalyticsService
{
    public function __construct(
        private readonly ReviewService $reviewService,
    ) {}

    /**
     * Mengambil ringkasan KPI analisis ulasan seluruh platform.
     *
     * @return array<string, int|float>
     */
    public function getSummaryKpis(): array
    {
        $totalReviews = ProductReview::count();
        $visibleReviews = ProductReview::where('is_hidden', false)->count();
        $hiddenReviews = $totalReviews - $visibleReviews;
        $avgRating = round((float) (ProductReview::where('is_hidden', false)->avg('rating') ?? 0), 2);

        return [
            'total_reviews' => $totalReviews,
            'visible_reviews' => $visibleReviews,
            'hidden_reviews' => $hiddenReviews,
            'avg_rating' => $avgRating,
        ];
    }

    /**
     * Mengambil distribusi jumlah ulasan per bintang (1 sampai 5) untuk Chart.js Bar Chart.
     *
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    public function getRatingDistribution(): array
    {
        $counts = ProductReview::select('rating', DB::raw('COUNT(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $labels = [];
        $data = [];

        for ($star = 1; $star <= 5; $star++) {
            $labels[] = $star . ' Bintang';
            $data[] = (int) ($counts[$star] ?? 0);
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Mengambil tabel rata-rata rating per produk beserta jumlah ulasan.
     */
    public function getProductRatings(): LengthAwarePaginator
    {
        return Product::with('store')
            ->withCount(['reviews as total_reviews_count', 'reviews as visible_reviews_count' => fn ($q) => $q->where('is_hidden', false)])
            ->withAvg(['reviews as computed_rating_avg' => fn ($q) => $q->where('is_hidden', false)], 'rating')
            ->having('total_reviews_count', '>', 0)
            ->orderByDesc('computed_rating_avg')
            ->orderByDesc('total_reviews_count')
            ->paginate(15, ['*'], 'products_page')
            ->withQueryString();
    }

    /**
     * Mengambil daftar ulasan terbaru untuk dimoderasi Admin (dapat difilter status tampil/sembunyi).
     */
    public function getLatestReviews(?string $status = null): LengthAwarePaginator
    {
        return ProductReview::with(['product.store', 'user', 'orderItem.order'])
            ->when($status === 'hidden', fn ($q) => $q->where('is_hidden', true))
            ->when($status === 'visible', fn ($q) => $q->where('is_hidden', false))
            ->latest()
            ->paginate(15, ['*'], 'reviews_page')
            ->withQueryString();
    }

    /**
     * Memoderasi ulasan (sembunyikan atau tampilkan kembali) dan hitung ulang rating produk.
     *
     * @param array<string, mixed> $data
     */
    public function moderate(ProductReview $review, array $data): ProductReview
    {
        $isHidden = (bool) $data['is_hidden'];

        $review->update([
            'is_hidden' => $isHidden,
            'hidden_reason' => $isHidden ? ($data['hidden_reason'] ?? null) : null,
        ]);

        $this->reviewService->recalculateProductRating($review->product_id);

        return $review->refresh();
    }
}
