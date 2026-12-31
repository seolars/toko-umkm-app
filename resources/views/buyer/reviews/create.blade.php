@extends('layouts.app')

@section('title', 'Tulis Ulasan Produk')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Tulis Ulasan & Rating</h1>
        <a href="{{ route('buyer.reviews.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        @if ($reviewableItems->isEmpty())
            <p class="text-sm text-gray-600">Tidak ada produk dari pesanan selesai yang menunggu ulasan saat ini.</p>
        @else
            <form action="{{ route('buyer.reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="order_item_id" class="block text-sm font-medium text-gray-700 mb-1">Produk yang Diulas <span class="text-red-500">*</span></label>
                    <select id="order_item_id" name="order_item_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Pilih Produk dari Pesanan --</option>
                        @foreach ($reviewableItems as $item)
                            <option value="{{ $item->id }}" @selected(old('order_item_id', $selectedOrderItemId) == $item->id)>
                                {{ $item->product_name }} ({{ $item->order?->invoice_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">Rating Bintang (1-5) <span class="text-red-500">*</span></label>
                    <select id="rating" name="rating" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', 5) == $i)>{{ $i }} Bintang {{ str_repeat('★', $i) }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Ulasan Produk <span class="text-red-500">*</span></label>
                    <textarea id="comment" name="comment" rows="4" required placeholder="Ceritakan pengalaman Anda menggunakan produk ini..."
                              class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('comment') }}</textarea>
                </div>

                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Foto Ulasan (Opsional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('buyer.reviews.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Kirim Ulasan</button>
                </div>
            </form>
        @endif
    </div>
@endsection
