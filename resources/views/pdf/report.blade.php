@extends('pdf.layout')

@section('title', 'Laporan ' . $report['code'])
@section('doc_title', $report['title'])
@section('doc_subtitle', $report['code'] . ' • ' . $report['subtitle'])
@section('footer_right', 'Periode: ' . $report['period'])

@section('content')
    <div style="margin-bottom: 10px; font-size: 9px; color: #374151;">
        <strong>Periode Laporan:</strong> {{ $report['period'] }}
    </div>

    @if (! empty($report['kpis']))
        <table class="kpi-table">
            <tr>
                @foreach (array_slice($report['kpis'], 0, 6) as $kpi)
                    <td style="width: {{ 100 / min(count($report['kpis']), 6) }}%;">
                        <div class="kpi-card">
                            <div class="kpi-label">{{ $kpi['label'] }}</div>
                            <div class="kpi-value">{{ $kpi['value'] }}</div>
                        </div>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    <div class="section-title">Rincian Data Laporan</div>
    <table class="data-table">
        <thead>
            <tr>
                @foreach ($report['columns'] as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($report['columns']) }}" class="text-center" style="padding: 16px; color: #6b7280;">
                        Tidak ada data pada periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
