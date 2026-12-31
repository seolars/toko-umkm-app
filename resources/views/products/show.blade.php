@extends('layouts.app')

@section('title', $product->name)

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <p class="text-xs font-medium text-emerald-600 uppercase tracking-wider">{{ $product->store?->name ?? 'Toko UMKM' }}</p>
            <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
        </div>
        <div class="flex items-center gap-2 text-sm">
            <span class="text-amber-500 font-bold text-base">★ {{ number_format((float) $product->rating_avg, 1) }}</span>
            <span class="text-gray-500">({{ $product->reviews->count() }} ulasan)</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                @if ($product->images->isNotEmpty())
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-72 object-cover rounded-lg">
                @else
                    <div class="w-full h-72 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                        Tidak ada foto produk
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                <p class="text-3xl font-bold text-emerald-700">Rp {{ number_format((float) $product->sell_price, 0, ',', '.') }}</p>
                <div class="flex flex-wrap gap-2 text-xs">
                    @foreach ($product->categories as $category)
                        <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $category->name }}</span>
                    @endforeach
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Stok: {{ $product->stock }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">Berat: {{ $product->weight_grams }} g</span>
                </div>
                <div class="pt-3 border-t border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900 mb-2">Deskripsi Produk</h2>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $product->description }}</p>
                </div>
            </div>
        </div>

        <!-- Daftar Ulasan Pembeli -->
        <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h2 class="text-lg font-bold text-gray-900">Ulasan Pembeli ({{ $product->reviews->count() }})</h2>
                <span class="text-sm font-semibold text-amber-600">Rating Rata-rata: {{ number_format((float) $product->rating_avg, 1) }} / 5.0</span>
            </div>

            <div class="space-y-4">
                @forelse ($product->reviews as $review)
                    <article class="p-4 rounded-lg border border-gray-100 bg-gray-50/50 space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $review->user?->name ?? 'Pembeli' }}</p>
                                <p class="text-xs text-gray-500">{{ $review->created_at?->format('d M Y') }}</p>
                            </div>
                            <span class="text-amber-500 font-semibold">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </span>
                        </div>
                        <p class="text-gray-800">{{ $review->comment }}</p>
                        @if ($review->photo_path)
                            <img src="{{ asset('storage/' . $review->photo_path) }}" alt="Foto ulasan pembeli" class="rounded-md border border-gray-200 max-h-40 object-cover">
                        @endif
                        @if ($review->seller_reply)
                            <div class="p-3 rounded bg-white border border-gray-200 text-xs text-gray-600">
                                <span class="font-semibold text-gray-800">Balasan Penjual:</span> {{ $review->seller_reply }}
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
