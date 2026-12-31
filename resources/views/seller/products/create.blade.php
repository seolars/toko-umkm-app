@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Produk Baru</h1>
        <a href="{{ route('seller.products.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-gray-200 shadow-sm p-6"
         x-data="{
            name: @js(old('name', '')),
            sellPrice: @js((string) old('sell_price', '')),
            costPrice: @js((string) old('cost_price', '0')),
            stock: @js((string) old('stock', '0')),
            touched: { name: false, sellPrice: false, costPrice: false, stock: false },
            get nameError() {
                if (!this.touched.name && this.name.length === 0) return '';
                return this.name.trim().length < 5 ? 'Nama produk minimal 5 karakter.' : '';
            },
            get sellPriceError() {
                if (!this.touched.sellPrice && this.sellPrice === '') return '';
                if (this.sellPrice === '' || isNaN(Number(this.sellPrice))) return 'Harga jual wajib berupa angka.';
                return Number(this.sellPrice) < 0 ? 'Harga jual tidak boleh negatif.' : '';
            },
            get costPriceError() {
                if (this.costPrice === '') return '';
                if (isNaN(Number(this.costPrice))) return 'HPP harus berupa angka.';
                return Number(this.costPrice) < 0 ? 'HPP tidak boleh negatif.' : '';
            },
            get stockError() {
                if (!this.touched.stock && this.stock === '') return '';
                const val = String(this.stock).trim();
                return /^\d+$/.test(val) ? '' : 'Stok harus berupa angka bulat non-negatif.';
            },
            get hasErrors() {
                return this.name.trim().length < 5
                    || this.sellPrice === ''
                    || isNaN(Number(this.sellPrice))
                    || Number(this.sellPrice) < 0
                    || (this.costPrice !== '' && (isNaN(Number(this.costPrice)) || Number(this.costPrice) < 0))
                    || !/^\d+$/.test(String(this.stock).trim());
            },
            onSubmit(event) {
                this.touched = { name: true, sellPrice: true, costPrice: true, stock: true };
                if (this.hasErrors) {
                    event.preventDefault();
                }
            }
         }">
        <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data"
              @submit="onSubmit($event)" novalidate class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" x-model="name" @input="touched.name = true" @blur="touched.name = true"
                           required
                           :class="nameError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500'"
                           class="w-full rounded-lg text-sm">
                    <p x-show="nameError" x-text="nameError" class="mt-1 text-xs text-red-600" style="display: none;"></p>
                </div>
                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku') }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="category_ids" class="block text-sm font-medium text-gray-700 mb-1">Kategori Produk <span class="text-red-500">*</span></label>
                <select id="category_ids" name="category_ids[]" multiple required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500 min-h-[100px]">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(in_array($category->id, old('category_ids', [])))>{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Tahan Ctrl/Cmd untuk memilih lebih dari satu kategori.</p>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="sell_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="sell_price" name="sell_price" x-model="sellPrice" @input="touched.sellPrice = true" @blur="touched.sellPrice = true"
                           step="any" required
                           :class="sellPriceError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500'"
                           class="w-full rounded-lg text-sm">
                    <p x-show="sellPriceError" x-text="sellPriceError" class="mt-1 text-xs text-red-600" style="display: none;"></p>
                </div>
                <div>
                    <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-1">HPP / Modal (Rp)</label>
                    <input type="number" id="cost_price" name="cost_price" x-model="costPrice" @input="touched.costPrice = true" @blur="touched.costPrice = true"
                           step="any"
                           :class="costPriceError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500'"
                           class="w-full rounded-lg text-sm">
                    <p x-show="costPriceError" x-text="costPriceError" class="mt-1 text-xs text-red-600" style="display: none;"></p>
                </div>
                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stok Awal <span class="text-red-500">*</span></label>
                    <input type="text" inputmode="numeric" id="stock" name="stock" x-model="stock" @input="touched.stock = true" @blur="touched.stock = true"
                           required
                           :class="stockError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-emerald-500 focus:ring-emerald-500'"
                           class="w-full rounded-lg text-sm">
                    <p x-show="stockError" x-text="stockError" class="mt-1 text-xs text-red-600" style="display: none;"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="weight_grams" class="block text-sm font-medium text-gray-700 mb-1">Berat (gram) <span class="text-red-500">*</span></label>
                    <input type="number" id="weight_grams" name="weight_grams" value="{{ old('weight_grams', 250) }}" min="1" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                    <select id="condition" name="condition" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="new" @selected(old('condition') === 'new')>Baru</option>
                        <option value="used" @selected(old('condition') === 'used')>Bekas</option>
                    </select>
                </div>
                <div>
                    <label for="min_stock_threshold" class="block text-sm font-medium text-gray-700 mb-1">Batas Stok Minimum</label>
                    <input type="number" id="min_stock_threshold" name="min_stock_threshold" value="{{ old('min_stock_threshold', 5) }}" min="0"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="images" class="block text-sm font-medium text-gray-700 mb-1">Foto Produk (Maks. 5)</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('seller.products.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit"
                        :disabled="hasErrors"
                        :class="hasErrors ? 'opacity-50 cursor-not-allowed' : 'hover:bg-emerald-700'"
                        class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium transition">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
@endsection
