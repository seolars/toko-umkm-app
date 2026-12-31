@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Pesanan {{ $order->invoice_number }}</h1>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('seller.orders.invoice-pdf', $order) }}" target="_blank"
               class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition">
                Cetak Invoice PDF
            </a>
            <a href="{{ route('seller.orders.packing-slip-pdf', $order) }}" target="_blank"
               class="px-3 py-1.5 rounded-lg border border-emerald-600 text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition">
                Cetak Label Pengiriman PDF
            </a>
            <a href="{{ route('seller.orders.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600 ml-2">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    @php $statusVal = $order->status instanceof \BackedEnum ? $order->status->value : $order->status; @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2 mb-4">Item Pesanan</h2>
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach ($order->items as $item)
                        <li class="py-3 flex justify-between gap-4">
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format((float) $item->sell_price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold text-gray-900">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="border-t border-gray-100 mt-4 pt-3 flex justify-between text-sm font-bold text-gray-900">
                    <span>Total Pesanan</span>
                    <span>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Perbarui Status</h2>
            <p class="text-xs text-gray-500">Status saat ini: <span class="font-semibold text-indigo-700">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span></p>
            <form action="{{ route('seller.orders.update', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Baru</label>
                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="processing">Diproses</option>
                        <option value="shipped">Dikirim</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Resi (Wajib jika dikirim)</label>
                    <input type="text" id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <textarea id="note" name="note" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Status</button>
            </form>
        </div>
    </div>
@endsection
