@extends('layouts.app')

@section('title', 'Performa Penjual')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Performa Penjual (3 Bulan Terakhir)</h1>
            <p class="text-sm text-gray-500 mt-1">Perbandingan omzet pesanan selesai antar toko UMKM dalam 3 bulan terakhir.</p>
        </div>
        <a href="{{ route('admin.reports.pdf', 'RPT-11') }}" target="_blank"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
            Cetak PDF (RPT-11)
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- KPI Ringkasan -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-emerald-600 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Toko UMKM</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($performance['kpis']['total_stores'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-indigo-600 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Omzet (3 Bulan)</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($performance['kpis']['total_omzet'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-amber-500 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Pesanan Selesai</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($performance['kpis']['total_orders'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-blue-500 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Kontribusi Komisi</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format($performance['kpis']['total_fee'], 0, ',', '.') }}</p>
            </div>
        </section>

        <!-- Bar Chart Perbandingan Omzet Antar Penjual -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Perbandingan Omzet Antar Penjual (3 Bulan Terakhir)</h2>
            <div class="relative h-80">
                <canvas id="seller-performance-chart"></canvas>
            </div>
        </section>

        <!-- Tabel Ringkasan Performa Penjual -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">Tabel Ringkasan Performa Penjual</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Toko UMKM</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Pemilik</th>
                            @foreach ($performance['months'] as $month)
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">{{ $month['label'] }}</th>
                            @endforeach
                            <th class="px-6 py-3 text-right font-semibold text-gray-600">Total Omzet</th>
                            <th class="px-6 py-3 text-center font-semibold text-gray-600">Order</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600">Komisi</th>
                            <th class="px-6 py-3 text-center font-semibold text-gray-600">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($performance['rows'] as $idx => $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $idx + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <a href="{{ route('admin.stores.show', $row['store']) }}" class="hover:text-emerald-600 transition">
                                        {{ $row['store']->name }}
                                    </a>
                                    <div class="text-xs text-gray-400">{{ $row['store']->city?->name ?? $row['store']->city_name }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $row['store']->owner?->name ?? '-' }}</td>
                                @foreach ($performance['months'] as $month)
                                    <td class="px-6 py-4 text-right text-gray-700 whitespace-nowrap">
                                        Rp {{ number_format((float) ($row['monthly'][$month['key']] ?? 0), 0, ',', '.') }}
                                    </td>
                                @endforeach
                                <td class="px-6 py-4 text-right font-bold text-emerald-700 whitespace-nowrap">
                                    Rp {{ number_format((float) $row['total_omzet'], 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $row['total_orders'] }}</td>
                                <td class="px-6 py-4 text-right text-gray-700 whitespace-nowrap">
                                    Rp {{ number_format((float) $row['total_fee'], 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-amber-600">
                                    ★ {{ number_format((float) $row['rating_avg'], 1) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 7 + count($performance['months']) }}" class="px-6 py-10 text-center text-gray-500">
                                    Belum ada data toko UMKM.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartData = @json($performance['chart']);
            const canvas = document.getElementById('seller-performance-chart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            new window.Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: chartData.datasets,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const val = Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                                    return `${ctx.dataset.label}: Rp ${val}`;
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID'),
                            },
                        },
                    },
                },
            });
        });
    </script>
@endpush
