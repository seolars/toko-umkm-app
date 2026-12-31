@extends('layouts.app')

@section('title', 'Ulasan Saya')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ulasan Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar rating dan ulasan yang telah Anda berikan pada produk UMKM.</p>
        </div>
        <a href="{{ route('buyer.reviews.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tulis Ulasan
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 space-y-3 text-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <a href="{{ route('products.show', $review->product_id) }}" class="font-semibold text-gray-900 hover:text-emerald-600 transition">
                            {{ $review->product?->name }}
                        </a>
                        <p class="text-xs text-gray-500">Invoice: {{ $review->orderItem?->order?->invoice_number ?? '-' }}</p>
                    </div>
                    <span class="text-amber-500 font-semibold text-base">
                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        <span class="text-xs text-gray-500 font-normal">({{ $review->rating }}/5)</span>
                    </span>
                </div>

                <p class="text-gray-700">{{ $review->comment }}</p>

                @if ($review->seller_reply)
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-100 text-xs text-gray-600">
                        <span class="font-semibold text-gray-800">Balasan Penjual:</span> {{ $review->seller_reply }}
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                    <a href="{{ route('products.show', $review->product_id) }}" class="text-gray-600 hover:text-gray-900 font-medium">Lihat Produk</a>
                    <a href="{{ route('buyer.reviews.show', $review) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                    <a href="{{ route('buyer.reviews.edit', $review) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                    <form action="{{ route('buyer.reviews.destroy', $review) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ulasan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500">
                Anda belum menulis ulasan produk.
            </div>
        @endforelse
    </div>
    @if ($reviews->hasPages())
        <div class="mt-6">{{ $reviews->links() }}</div>
    @endif
@endsection
