@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Keranjang Belanja</h1>
        <p class="text-sm text-gray-500 mt-1">Item belanja dikelompokkan berdasarkan toko UMKM.</p>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        @forelse ($cartItems as $storeId => $items)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-3 bg-gray-50 border-b border-gray-200 font-semibold text-sm text-gray-800">
                    Toko: {{ $items->first()?->store?->name ?? 'Toko #' . $storeId }}
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($items as $item)
                        @php $price = (float) ($item->variant?->sell_price ?? $item->product?->sell_price ?? 0); @endphp
                        <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->product?->name }}</p>
                                @if ($item->variant)
                                    <p class="text-xs text-gray-500">Varian: {{ $item->variant->name }}</p>
                                @endif
                                <p class="text-emerald-700 font-semibold mt-0.5">Rp {{ number_format($price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <form action="{{ route('buyer.cart-items.update', $item) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="qty" value="{{ $item->qty }}" min="1" class="w-20 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-medium hover:bg-emerald-100">Ubah</button>
                                </form>
                                <form action="{{ route('buyer.cart-items.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-10 text-center text-gray-500">
                Keranjang belanja Anda masih kosong.
            </div>
        @endforelse
    </div>
@endsection
