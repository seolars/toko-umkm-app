@extends('layouts.app')

@section('title', 'Produk Toko')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Katalog Produk</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola produk, harga jual, HPP, dan stok toko Anda.</p>
        </div>
        <a href="{{ route('seller.products.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Produk
        </a>
    </div>
@endsection

@section('content')
    <!-- Form Pencarian & Filter Produk -->
    <form method="GET" action="{{ route('seller.products.index') }}"
          class="mb-5 bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari Nama Produk</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Ketik nama produk..."
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="category_id" class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select id="category_id" name="category_id"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="min_price" class="block text-xs font-medium text-gray-600 mb-1">Harga Min (Rp)</label>
                <input type="number" id="min_price" name="min_price" value="{{ request('min_price') }}"
                       min="0" placeholder="0"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="max_price" class="block text-xs font-medium text-gray-600 mb-1">Harga Maks (Rp)</label>
                <input type="number" id="max_price" name="max_price" value="{{ request('max_price') }}"
                       min="0" placeholder="Tanpa batas"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>

        <div class="mt-3 flex items-center justify-end gap-2">
            <a href="{{ route('seller.products.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                Reset
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
                Terapkan Filter
            </button>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Produk</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kategori</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">SKU</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Harga Jual</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Stok</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                        @php $statusVal = $product->status instanceof \BackedEnum ? $product->status->value : $product->status; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-gray-600 text-xs">{{ $product->categories->pluck('name')->join(', ') ?: '-' }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $product->sku }}</td>
                            <td class="px-6 py-4 text-right text-gray-900">Rp {{ number_format((float) $product->sell_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center {{ $product->stock <= $product->min_stock_threshold ? 'text-red-600 font-semibold' : 'text-gray-700' }}">{{ $product->stock }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusVal === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($statusVal) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('seller.products.show', $product) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('seller.products.edit', $product) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                Tidak ada produk yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($products, 'hasPages') && $products->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $products->links() }}</div>
        @endif
    </div>
@endsection
