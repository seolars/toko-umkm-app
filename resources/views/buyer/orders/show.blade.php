@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Pesanan {{ $order->invoice_number }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('buyer.orders.invoice-pdf', $order) }}" target="_blank"
               class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition">
                Cetak Invoice PDF
            </a>
            <a href="{{ route('buyer.orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    @php $statusVal = $order->status instanceof \BackedEnum ? $order->status->value : $order->status; @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Item dari {{ $order->store?->name }}</h2>
            <ul class="divide-y divide-gray-100 text-sm">
                @foreach ($order->items as $item)
                    <li class="py-3 flex justify-between items-center gap-4">
                        <div>
                            <a href="{{ route('products.show', $item->product_id) }}" class="font-medium text-gray-900 hover:text-emerald-600">{{ $item->product_name }}</a>
                            <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format((float) $item->sell_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            @if (in_array($statusVal, ['delivered', 'completed']) && ! $item->review)
                                <a href="{{ route('buyer.reviews.create', ['order_item_id' => $item->id]) }}"
                                   class="px-3 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-medium hover:bg-emerald-100">
                                    Beri Ulasan
                                </a>
                            @endif
                            <p class="font-semibold text-gray-900">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-gray-100 pt-3 flex justify-between text-sm font-bold text-gray-900">
                <span>Total Bayar</span>
                <span>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4 text-sm">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Status & Pengiriman</h2>
            <p>Status: <span class="font-semibold text-indigo-700">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span></p>
            <p>Kurir: <span class="text-gray-800">{{ $order->courier_name }}</span></p>
            <p>Resi: <span class="font-mono text-gray-800">{{ $order->tracking_number ?? '-' }}</span></p>

            @if (in_array($statusVal, ['shipped', 'delivered']))
                <form action="{{ route('buyer.orders.update', $order) }}" method="POST" class="pt-3 border-t border-gray-100">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
                        Konfirmasi Pesanan Diterima
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
