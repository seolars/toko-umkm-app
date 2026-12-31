@extends('layouts.app')

@section('title', 'Detail Ulasan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Ulasan</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.show', $review->product_id) }}" class="px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-medium hover:bg-emerald-50 transition">Lihat Detail Produk</a>
            <a href="{{ route('buyer.reviews.edit', $review) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('buyer.reviews.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4 text-sm">
        <div class="flex items-start justify-between border-b border-gray-100 pb-3">
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $review->product?->name }}</h2>
                <p class="text-xs text-gray-500">Toko: {{ $review->product?->store?->name ?? '-' }} &middot; Invoice: {{ $review->orderItem?->order?->invoice_number ?? '-' }}</p>
            </div>
            <span class="text-amber-500 font-semibold text-lg">
                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
            </span>
        </div>

        <p class="text-gray-800 whitespace-pre-line">{{ $review->comment }}</p>

        @if ($review->photo_path)
            <img src="{{ asset('storage/' . $review->photo_path) }}" alt="Foto ulasan" class="rounded-lg border border-gray-200 max-h-64 object-cover">
        @endif

        @if ($review->seller_reply)
            <div class="p-4 rounded-lg bg-gray-50 border border-gray-200">
                <p class="font-semibold text-gray-800 mb-1">Balasan Penjual:</p>
                <p class="text-gray-700">{{ $review->seller_reply }}</p>
            </div>
        @endif
    </div>
@endsection
