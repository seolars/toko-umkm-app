@extends('layouts.app')

@section('title', 'Wishlist Saya')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Wishlist Saya</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar produk UMKM favorit yang Anda simpan.</p>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse ($wishlists as $wishlist)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="p-4 space-y-2">
                    <p class="text-xs text-gray-500">{{ $wishlist->product?->store?->name ?? '-' }}</p>
                    <h3 class="font-semibold text-gray-900 text-sm line-clamp-2">{{ $wishlist->product?->name }}</h3>
                    <p class="text-emerald-700 font-bold text-sm">Rp {{ number_format((float) ($wishlist->product?->sell_price ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between text-xs">
                    <form action="{{ route('buyer.cart-items.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $wishlist->product_id }}">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="text-emerald-600 hover:text-emerald-800 font-medium">+ Keranjang</button>
                    </form>
                    <form action="{{ route('buyer.wishlists.destroy', $wishlist) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-4 bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500">
                Belum ada produk di wishlist Anda.
            </div>
        @endforelse
    </div>
    @if ($wishlists->hasPages())
        <div class="mt-6">{{ $wishlists->links() }}</div>
    @endif
@endsection
