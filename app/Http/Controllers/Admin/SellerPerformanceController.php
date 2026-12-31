<?php

/**
 * Tujuan file: Controller halaman perbandingan performa dan omzet penjual (3 bulan terakhir) untuk Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SellerPerformanceService;
use Illuminate\View\View;

class SellerPerformanceController extends Controller
{
    public function __construct(
        private readonly SellerPerformanceService $performanceService,
    ) {}

    /**
     * Menampilkan bar chart perbandingan omzet 3 bulan terakhir antar penjual beserta tabel ringkasan.
     */
    public function index(): View
    {
        $performance = $this->performanceService->getThreeMonthPerformance();

        return view('admin.seller-performance.index', compact('performance'));
    }
}
