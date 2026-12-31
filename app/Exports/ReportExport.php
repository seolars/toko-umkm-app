<?php

/**
 * Tujuan file: Class Export Excel (.xlsx) generik berbasis maatwebsite/excel
 * untuk seluruh laporan analitik TokoKita (RPT-02 s.d. RPT-12).
 */

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    /**
     * @param array<string, mixed> $report
     */
    public function __construct(
        private readonly array $report,
    ) {}

    /**
     * Mengembalikan seluruh baris data laporan.
     *
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        return $this->report['rows'] ?? [];
    }

    /**
     * Mengembalikan judul kolom header tabel.
     *
     * @return array<int, string>
     */
    public function headings(): array
    {
        return $this->report['columns'] ?? [];
    }

    /**
     * Mengembalikan nama sheet Excel (maksimal 31 karakter).
     */
    public function title(): string
    {
        return substr($this->report['code'] ?? 'Laporan', 0, 31);
    }

    /**
     * Menerapkan gaya header selaras dengan tema hijau emerald TokoKita.
     *
     * @return array<int, array<string, mixed>>
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '059669'],
                ],
            ],
        ];
    }
}
