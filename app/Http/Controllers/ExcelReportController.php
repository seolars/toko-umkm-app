<?php

/**
 * Tujuan file: Controller ekspor laporan Excel (.xlsx) untuk RPT-02 s.d. RPT-12
 * menggunakan maatwebsite/excel dan ReportService.
 */

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExcelReportController extends Controller
{
    /** @var array<int, string> */
    private const SELLER_EXCEL_CODES = [
        'RPT-02', 'RPT-03', 'RPT-04', 'RPT-05',
        'RPT-06', 'RPT-07', 'RPT-08', 'RPT-09',
    ];

    /** @var array<int, string> */
    private const ADMIN_EXCEL_CODES = [
        'RPT-10', 'RPT-11', 'RPT-12',
    ];

    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    /**
     * Mengunduh laporan Excel (.xlsx) milik Penjual (RPT-02 s.d. RPT-09).
     */
    public function sellerReport(Request $request, string $code): BinaryFileResponse
    {
        $code = strtoupper($code);
        abort_unless(in_array($code, self::SELLER_EXCEL_CODES, true), 404, 'Laporan Excel tidak tersedia untuk kode ini.');

        $store = $request->user()->store;
        abort_if($store === null, 404, 'Toko UMKM belum terdaftar.');

        [$start, $end] = $this->resolveDateRange($request);
        $report = $this->reportService->buildSellerReport($store, $code, $start, $end);
        $filename = strtolower($report['code']) . '-' . now()->format('Ymd') . '.xlsx';

        return Excel::download(new ReportExport($report), $filename);
    }

    /**
     * Mengunduh laporan Excel (.xlsx) untuk Admin (RPT-10 s.d. RPT-12).
     */
    public function adminReport(Request $request, string $code): BinaryFileResponse
    {
        $code = strtoupper($code);
        abort_unless(in_array($code, self::ADMIN_EXCEL_CODES, true), 404, 'Laporan Excel tidak tersedia untuk kode ini.');

        [$start, $end] = $this->resolveDateRange($request);
        $report = $this->reportService->buildAdminReport($code, $start, $end);
        $filename = strtolower($report['code']) . '-' . now()->format('Ymd') . '.xlsx';

        return Excel::download(new ReportExport($report), $filename);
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
