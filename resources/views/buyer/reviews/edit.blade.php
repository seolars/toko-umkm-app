@extends('layouts.app')

@section('title', 'Ubah Ulasan')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ubah Ulasan Produk</h1>
        <a href="{{ route('buyer.reviews.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="mb-5 p-4 bg-gray-50 rounded-lg text-sm">
            <p class="font-semibold text-gray-900">{{ $review->product?->name }}</p>
            <p class="text-xs text-gray-500">Invoice: {{ $review->orderItem?->order?->invoice_number ?? '-' }}</p>
        </div>

        <form action="{{ route('buyer.reviews.update', $review) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">Rating Bintang (1-5) <span class="text-red-500">*</span></label>
                <select id="rating" name="rating" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('rating', $review->rating) == $i)>{{ $i }} Bintang {{ str_repeat('★', $i) }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Ulasan Produk <span class="text-red-500">*</span></label>
                <textarea id="comment" name="comment" rows="4" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('comment', $review->comment) }}</textarea>
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Ulasan (Opsional)</label>
                <input type="file" id="photo" name="photo" accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('buyer.reviews.show', $review) }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Perbarui Ulasan</button>
            </div>
        </form>
    </div>
@endsection
