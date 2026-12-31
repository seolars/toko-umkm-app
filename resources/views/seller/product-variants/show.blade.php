@extends('layouts.app')

@section('title', 'Detail Varian Produk')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Varian: {{ $productVariant->name }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.product-variants.edit', $productVariant) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('seller.product-variants.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Produk Induk</dt><dd class="font-medium text-gray-900">{{ $productVariant->product?->name ?? '-' }}</dd>
            <dt class="text-gray-500">Nama Varian</dt><dd class="font-medium text-gray-900">{{ $productVariant->name }}</dd>
            <dt class="text-gray-500">SKU</dt><dd class="font-mono text-gray-900">{{ $productVariant->sku }}</dd>
            <dt class="text-gray-500">Harga Jual</dt><dd class="font-bold text-emerald-700">Rp {{ number_format((float) $productVariant->sell_price, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">HPP / Modal</dt><dd class="text-gray-900">Rp {{ number_format((float) $productVariant->cost_price, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">Stok</dt><dd class="text-gray-900">{{ $productVariant->stock }} (min: {{ $productVariant->min_stock_threshold }})</dd>
        </dl>
    </div>
@endsection
