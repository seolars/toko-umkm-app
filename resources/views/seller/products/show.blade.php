@extends('layouts.app')

@section('title', 'Detail Produk')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.products.edit', $product) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('seller.products.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Informasi Produk</h2>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-gray-500">SKU</dt><dd class="font-mono text-gray-900">{{ $product->sku }}</dd>
                <dt class="text-gray-500">Harga Jual</dt><dd class="font-bold text-emerald-700">Rp {{ number_format((float) $product->sell_price, 0, ',', '.') }}</dd>
                <dt class="text-gray-500">HPP / Modal</dt><dd class="text-gray-900">Rp {{ number_format((float) $product->cost_price, 0, ',', '.') }}</dd>
                <dt class="text-gray-500">Stok</dt><dd class="text-gray-900">{{ $product->stock }} (min: {{ $product->min_stock_threshold }})</dd>
                <dt class="text-gray-500">Berat</dt><dd class="text-gray-900">{{ $product->weight_grams }} gram</dd>
                <dt class="text-gray-500">Kategori</dt><dd class="text-gray-900">{{ $product->categories->pluck('name')->join(', ') ?: '-' }}</dd>
            </dl>
            <div class="pt-3 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700 mb-1">Deskripsi</h3>
                <p class="text-sm text-gray-600 whitespace-pre-line">{{ $product->description }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-3">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Galeri Foto ({{ $product->images->count() }})</h2>
            <div class="grid grid-cols-2 gap-2">
                @forelse ($product->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="h-28 w-full object-cover rounded-lg border border-gray-200">
                @empty
                    <p class="col-span-2 text-sm text-gray-500">Belum ada foto produk.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
