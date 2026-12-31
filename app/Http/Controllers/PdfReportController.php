<?php

/**
 * Tujuan file: Controller pencetakan PDF (Invoice, Packing Slip, dan Laporan RPT-01 s.d. RPT-12)
 * menggunakan barryvdh/laravel-dompdf.
 */

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PdfReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    /**
     * Menampilkan halaman pusat cetak laporan PDF untuk Penjual (RPT-01 s.d. RPT-09).
     */
    public function sellerIndex(): View
    {
        $catalog = $this->reportService->sellerReportCatalog();

        return view('seller.reports.index', compact('catalog'));
    }

    /**
     * Menampilkan halaman pusat cetak laporan PDF untuk Admin (RPT-10 s.d. RPT-12).
     */
    public function adminIndex(): View
    {
        $catalog = $this->reportService->adminReportCatalog();

        return view('admin.reports.index', compact('catalog'));
    }

    /**
     * Mengunduh/menampilkan PDF laporan analitik Penjual (RPT-01 s.d. RPT-09).
     */
    public function sellerReport(Request $request, string $code): Response
    {
        $store = $request->user()->store;
        abort_if($store === null, 404, 'Toko UMKM belum terdaftar.');

        [$start, $end] = $this->resolveDateRange($request);
        $report = $this->reportService->buildSellerReport($store, $code, $start, $end);

        return Pdf::loadView('pdf.report', compact('report'))
            ->setPaper('a4', 'landscape')
            ->stream(strtolower($report['code']) . '-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Mengunduh/menampilkan PDF laporan analitik Admin (RPT-10 s.d. RPT-12).
     */
    public function adminReport(Request $request, string $code): Response
    {
        [$start, $end] = $this->resolveDateRange($request);
        $report = $this->reportService->buildAdminReport($code, $start, $end);

        return Pdf::loadView('pdf.report', compact('report'))
            ->setPaper('a4', 'landscape')
            ->stream(strtolower($report['code']) . '-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Mencetak Invoice Pesanan (PDF) untuk Penjual.
     */
    public function sellerInvoice(Request $request, Order $order): Response
    {
        abort_if($order->store_id !== $request->user()->store?->id, 403);

        return $this->renderInvoice($order);
    }

    /**
     * Mencetak Label Pengiriman / Packing Slip (PDF) untuk Penjual.
     */
    public function sellerPackingSlip(Request $request, Order $order): Response
    {
        abort_if($order->store_id !== $request->user()->store?->id, 403);
        $order->load(['store.city', 'buyer', 'items']);

        return Pdf::loadView('pdf.packing-slip', compact('order'))
            ->setPaper('a5', 'portrait')
            ->stream('label-pengiriman-' . str_replace('/', '-', $order->invoice_number) . '.pdf');
    }

    /**
     * Mencetak Invoice Pesanan (PDF) untuk Pembeli.
     */
    public function buyerInvoice(Request $request, Order $order): Response
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        return $this->renderInvoice($order);
    }

    /**
     * Render template PDF Invoice bersama untuk Penjual maupun Pembeli.
     */
    private function renderInvoice(Order $order): Response
    {
        $order->load(['store.city', 'buyer', 'items', 'payment']);

        return Pdf::loadView('pdf.invoice', compact('order'))
            ->setPaper('a4', 'portrait')
            ->stream('invoice-' . str_replace('/', '-', $order->invoice_number) . '.pdf');
    }

    /**
     * Mengambil rentang tanggal dari query string dengan default 30 hari terakhir.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->string('start_date'))
            : now()->subDays(30);

        $end = $request->filled('end_date')
            ? Carbon::parse($request->string('end_date'))
            : now();

        return [$start, $end];
    }
}
