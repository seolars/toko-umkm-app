<?php

/**
 * Tujuan file: Controller halaman analisis ulasan & moderasi rating produk oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateReviewRequest;
use App\Models\ProductReview;
use App\Services\ReviewAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewAnalyticsController extends Controller
{
    public function __construct(
        private readonly ReviewAnalyticsService $analyticsService,
    ) {}

    /**
     * Menampilkan ringkasan KPI, grafik distribusi rating 1-5 bintang, rata-rata rating per produk,
     * dan daftar ulasan terbaru yang dapat dimoderasi.
     */
    public function index(Request $request): View
    {
        $status = $request->filled('status') ? (string) $request->string('status') : null;

        $kpis = $this->analyticsService->getSummaryKpis();
        $distribution = $this->analyticsService->getRatingDistribution();
        $productRatings = $this->analyticsService->getProductRatings();
        $latestReviews = $this->analyticsService->getLatestReviews($status);

        return view('admin.review-analytics.index', compact(
            'kpis',
            'distribution',
            'productRatings',
            'latestReviews',
            'status',
        ));
    }

    /**
     * Menyembunyikan atau menampilkan kembali ulasan pembeli serta memperbarui rata-rata rating produk.
     */
    public function update(ModerateReviewRequest $request, ProductReview $review): RedirectResponse
    {
        $this->analyticsService->moderate($review, $request->validated());

        $message = $request->boolean('is_hidden')
            ? 'Ulasan berhasil disembunyikan dari publik.'
            : 'Ulasan berhasil ditampilkan kembali.';

        return back()->with('success', $message);
    }
}
