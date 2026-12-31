@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transaksi Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau dan verifikasi pembayaran transaksi checkout multi-toko.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                @foreach (\App\Enums\PaymentStatus::cases() as $case)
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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kode Pembayaran</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Pembeli</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Metode</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Total</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Order</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($payments as $payment)
                        @php
                            $statusVal = $payment->status instanceof \BackedEnum ? $payment->status->value : $payment->status;
                            $badge = match ($statusVal) {
                                'paid' => 'bg-emerald-100 text-emerald-800',
                                'waiting_verification' => 'bg-amber-100 text-amber-800',
                                'rejected', 'expired' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-gray-900">{{ $payment->payment_code }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $payment->user?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-center text-gray-600">{{ str_replace('_', ' ', ucfirst($payment->method)) }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-900">Rp {{ number_format((float) $payment->grand_total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-gray-600">{{ $payment->orders_count }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">Belum ada transaksi pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
