@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pesanan Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau status pengiriman dan riwayat belanja Anda.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                @foreach (\App\Enums\OrderStatus::cases() as $case)
                    <option value="{{ $case->value }}" @selected(request('status') === $case->value)>{{ str_replace('_', ' ', ucfirst($case->value)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-900">Filter</button>
        </form>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Invoice</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Toko</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Total</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        @php $statusVal = $order->status instanceof \BackedEnum ? $order->status->value : $order->status; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-gray-900">{{ $order->invoice_number }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $order->store?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span></td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('buyer.orders.show', $order) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">Anda belum memiliki pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
