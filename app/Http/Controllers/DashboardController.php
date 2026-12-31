<?php

/**
 * Tujuan file: Controller Dashboard Utama dengan caching 10 menit, KPI real-time,
 * grafik Chart.js (JSON), dan aksi Refresh Data untuk membersihkan cache.
 */

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    /**
     * Menampilkan halaman dashboard utama sesuai peran pengguna.
     */
    public function index(Request $request): View
    {
        $dashboard = $this->analyticsService->forUser($request->user());

        return view('dashboard', compact('dashboard'));
    }

    /**
     * Mengembalikan JSON metrik KPI & grafik (di-cache 10 menit, atau refresh paksa jika ?refresh=1).
     */
    public function metrics(Request $request): JsonResponse
    {
        $forceRefresh = $request->boolean('refresh', false);

        return response()->json(
            $this->analyticsService->forUser($request->user(), forceRefresh: $forceRefresh)
        );
    }

    /**
     * Membersihkan cache dashboard pengguna lalu memuat ulang data terbaru.
     */
    public function refresh(Request $request): JsonResponse
    {
        $this->analyticsService->clearCache($request->user());

        return response()->json(
            $this->analyticsService->forUser($request->user(), forceRefresh: true)
        );
    }
}
