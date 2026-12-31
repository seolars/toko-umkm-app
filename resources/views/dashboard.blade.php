@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard {{ $dashboard['role_label'] }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan KPI &amp; grafik tren (cache 10 menit, auto-refresh setiap 5 menit).
            </p>
        </div>
        <div class="flex items-center gap-3 text-xs text-gray-500">
            <span>Diperbarui: <strong id="dashboard-updated-at" class="text-gray-800">{{ $dashboard['updated_at'] }}</strong></span>
            <button type="button" id="refresh-dashboard-btn"
                    class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700 transition">
                Refresh Data
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Kartu KPI Real-Time -->
        <section id="kpi-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($dashboard['kpis'] as $kpi)
                <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-emerald-600 shadow-sm p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ $kpi['label'] }}</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $kpi['value'] }}</p>
                </div>
            @endforeach
        </section>

        <!-- Grid Grafik Chart.js -->
        @if (! empty($dashboard['charts']))
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($dashboard['charts'] as $key => $chart)
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 {{ $key === 'trend' ? 'lg:col-span-2' : '' }}">
                        <h2 class="text-sm font-semibold text-gray-900 mb-4">{{ $chart['title'] }}</h2>
                        <div class="relative {{ $chart['type'] === 'doughnut' ? 'h-72 max-w-md mx-auto' : 'h-72' }}">
                            <canvas id="chart-{{ $key }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const initialData = @json($dashboard);
            const chartInstances = {};

            function renderKpis(kpis) {
                const grid = document.getElementById('kpi-grid');
                if (!grid) return;
                grid.innerHTML = kpis.map(kpi => `
                    <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-emerald-600 shadow-sm p-5">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">${kpi.label}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900">${kpi.value}</p>
                    </div>
                `).join('');
            }

            function renderCharts(charts) {
                if (typeof window.Chart === 'undefined') return;

                Object.entries(charts || {}).forEach(([key, cfg]) => {
                    const canvas = document.getElementById(`chart-${key}`);
                    if (!canvas) return;

                    if (chartInstances[key]) {
                        chartInstances[key].data.labels = cfg.labels;
                        chartInstances[key].data.datasets = cfg.datasets;
                        chartInstances[key].update();
                        return;
                    }

                    const isDoughnut = cfg.type === 'doughnut';
                    chartInstances[key] = new window.Chart(canvas.getContext('2d'), {
                        type: cfg.type,
                        data: {
                            labels: cfg.labels,
                            datasets: cfg.datasets,
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: isDoughnut ? 'bottom' : 'top',
                                },
                            },
                            scales: isDoughnut ? {} : {
                                y: {
                                    beginAtZero: true,
                                },
                            },
                        },
                    });
                });
            }

            async function refreshMetrics(force = false) {
                const refreshBtn = document.getElementById('refresh-dashboard-btn');
                if (force && refreshBtn) {
                    refreshBtn.disabled = true;
                    refreshBtn.textContent = 'Memuat...';
                }

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const url = force ? '{{ route('dashboard.refresh') }}' : '{{ route('dashboard.metrics') }}';
                    const options = force
                        ? {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken || '',
                            },
                        }
                        : { headers: { 'Accept': 'application/json' } };

                    const res = await fetch(url, options);
                    if (!res.ok) return;
                    const data = await res.json();
                    renderKpis(data.kpis);
                    renderCharts(data.charts);
                    const updatedEl = document.getElementById('dashboard-updated-at');
                    if (updatedEl && data.updated_at) {
                        updatedEl.textContent = data.updated_at;
                    }
                } catch (err) {
                    console.warn('Gagal memperbarui metrik dashboard:', err);
                } finally {
                    if (force && refreshBtn) {
                        refreshBtn.disabled = false;
                        refreshBtn.textContent = 'Refresh Data';
                    }
                }
            }

            renderCharts(initialData.charts);

            const refreshBtn = document.getElementById('refresh-dashboard-btn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', () => refreshMetrics(true));
            }

            // Refresh otomatis setiap 5 menit (300.000 ms)
            setInterval(() => refreshMetrics(false), 300000);
        });
    </script>
@endpush
