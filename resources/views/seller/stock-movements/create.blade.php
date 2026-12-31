@extends('layouts.app')

@section('title', 'Penyesuaian Stok')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Penyesuaian Stok Manual</h1>
        <a href="{{ route('seller.stock-movements.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('seller.stock-movements.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Produk <span class="text-red-500">*</span></label>
                <select id="product_id" name="product_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} (Stok: {{ $product->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Mutasi <span class="text-red-500">*</span></label>
                    <select id="type" name="type" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (\App\Enums\StockMovementType::cases() as $case)
                            <option value="{{ $case->value }}" @selected(old('type') === $case->value)>{{ $case->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="qty_change" class="block text-sm font-medium text-gray-700 mb-1">Perubahan Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" id="qty_change" name="qty_change" value="{{ old('qty_change') }}" placeholder="contoh: 10 atau -5" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan <span class="text-red-500">*</span></label>
                <textarea id="notes" name="notes" rows="3" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('seller.stock-movements.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Penyesuaian</button>
            </div>
        </form>
    </div>
@endsection
