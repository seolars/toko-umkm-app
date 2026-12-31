@extends('layouts.app')

@section('title', 'Analisis Ulasan')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Analisis Ulasan & Moderasi Rating</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau distribusi bintang, rata-rata rating per produk, dan moderasi ulasan pembeli.</p>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- KPI Ringkasan -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-emerald-600 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Total Ulasan</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($kpis['total_reviews'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-amber-500 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Rata-rata Rating Publik</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">★ {{ number_format($kpis['avg_rating'], 2) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-blue-500 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Ulasan Tampil</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($kpis['visible_reviews'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-red-500 shadow-sm p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Disembunyikan</p>
                <p class="mt-2 text-2xl font-bold text-red-600">{{ number_format($kpis['hidden_reviews'], 0, ',', '.') }}</p>
            </div>
        </section>

        <!-- Bar Chart Distribusi Rating 1-5 Bintang -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Distribusi Rating Semua Produk (1–5 Bintang)</h2>
            <div class="relative h-72">
                <canvas id="rating-distribution-chart"></canvas>
            </div>
        </section>

        <!-- Tabel Rata-rata Rating per Produk -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">Rata-rata Rating per Produk</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Produk</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Toko UMKM</th>
                            <th class="px-6 py-3 text-center font-semibold text-gray-600">Total Ulasan</th>
                            <th class="px-6 py-3 text-center font-semibold text-gray-600">Ulasan Publik</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600">Rata-rata Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($productRatings as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-emerald-600 transition">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $product->store?->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $product->total_reviews_count }}</td>
                                <td class="px-6 py-4 text-center text-gray-700">{{ $product->visible_reviews_count }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-amber-600">
                                    ★ {{ number_format((float) ($product->computed_rating_avg ?? 0), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada produk yang memiliki ulasan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($productRatings->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">{{ $productRatings->links() }}</div>
            @endif
        </section>

        <!-- Daftar Ulasan Terbaru untuk Moderasi Admin -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-base font-semibold text-gray-900">Daftar Ulasan Terbaru (Moderasi Admin)</h2>
                <form method="GET" action="{{ route('admin.review-analytics.index') }}" class="flex items-center gap-2">
                    <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua Status</option>
                        <option value="visible" @selected($status === 'visible')>Tampil</option>
                        <option value="hidden" @selected($status === 'hidden')>Disembunyikan</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-900">Filter</button>
                </form>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($latestReviews as $review)
                    <div class="p-5 flex flex-col lg:flex-row lg:items-start justify-between gap-4 text-sm">
                        <div class="space-y-1.5 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold text-gray-900">{{ $review->user?->name ?? 'Pembeli' }}</span>
                                <span class="text-gray-400">&middot;</span>
                                <a href="{{ route('products.show', $review->product_id) }}" class="text-emerald-700 font-medium hover:underline">
                                    {{ $review->product?->name ?? '-' }}
                                </a>
                                <span class="text-amber-500 font-semibold">
                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                </span>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $review->is_hidden ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $review->is_hidden ? 'Disembunyikan' : 'Tampil' }}
                                </span>
                            </div>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                            <p class="text-xs text-gray-400">
                                Toko: {{ $review->product?->store?->name ?? '-' }} &middot; {{ $review->created_at?->format('d M Y H:i') }}
                                @if ($review->hidden_reason)
                                    &middot; <span class="text-red-600">Alasan: {{ $review->hidden_reason }}</span>
                                @endif
                            </p>
                        </div>

                        <form action="{{ route('admin.review-analytics.update', $review) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_hidden" value="{{ $review->is_hidden ? 0 : 1 }}">
                            @if (! $review->is_hidden)
                                <input type="text" name="hidden_reason" placeholder="Alasan (opsional)"
                                       class="rounded-lg border-gray-300 text-xs focus:border-emerald-500 focus:ring-emerald-500">
                            @endif
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ $review->is_hidden ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-red-50 text-red-700 border border-red-200 hover:bg-red-100' }}">
                                {{ $review->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-10 text-center text-gray-500 text-sm">Belum ada ulasan yang perlu dimoderasi.</div>
                @endforelse
            </div>
            @if ($latestReviews->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">{{ $latestReviews->links() }}</div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dist = @json($distribution);
            const canvas = document.getElementById('rating-distribution-chart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            new window.Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: dist.labels,
                    datasets: [{
                        label: 'Jumlah Ulasan',
                        data: dist.data,
                        backgroundColor: ['#ef4444', '#f97316', '#f59e0b', '#10b981', '#059669'],
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                        },
                    },
                },
            });
        });
    </script>
@endpush
