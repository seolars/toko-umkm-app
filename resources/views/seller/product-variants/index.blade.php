@extends('layouts.app')

@section('title', 'Varian Produk')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Varian Produk</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola varian ukuran, rasa, atau tipe beserta harga dan stok masing-masing.</p>
        </div>
        <a href="{{ route('seller.product-variants.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Varian
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Produk Induk</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Varian</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">SKU</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Harga Jual</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Stok</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($variants as $variant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-700">{{ $variant->product?->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $variant->name }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $variant->sku }}</td>
                            <td class="px-6 py-4 text-right text-gray-900">Rp {{ number_format((float) $variant->sell_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center {{ $variant->stock <= $variant->min_stock_threshold ? 'text-red-600 font-semibold' : 'text-gray-700' }}">{{ $variant->stock }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('seller.product-variants.show', $variant) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('seller.product-variants.edit', $variant) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('seller.product-variants.destroy', $variant) }}" method="POST" class="inline" onsubmit="return confirm('Hapus varian produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada varian produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($variants, 'hasPages') && $variants->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $variants->links() }}</div>
        @endif
    </div>
@endsection
