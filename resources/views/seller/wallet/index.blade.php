@extends('layouts.app')

@section('title', 'Saldo & Payout')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Saldo Wallet & Pencairan Dana</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau mutasi saldo penjualan dan ajukan pencairan ke rekening bank toko.</p>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
            <div class="bg-emerald-600 text-white rounded-xl shadow-sm p-6">
                <p class="text-sm text-emerald-100">Saldo Tersedia</p>
                <p class="text-3xl font-bold mt-1">Rp {{ number_format((float) ($store?->wallet_balance ?? 0), 0, ',', '.') }}</p>
                @if ($store)
                    <p class="text-xs text-emerald-100 mt-3">{{ $store->bank_name }} &middot; {{ $store->bank_account_number }}</p>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-base font-semibold text-gray-900 mb-4">Ajukan Pencairan Dana</h2>
                <form action="{{ route('seller.wallet.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="number" id="amount" name="amount" min="10000" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ajukan Payout</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">Riwayat Mutasi Wallet</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Keterangan</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600">Nominal</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-600">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $tx)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $tx->created_at?->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-gray-900">{{ $tx->description }}</td>
                                <td class="px-6 py-4 text-right font-semibold {{ (float) $tx->amount >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format((float) $tx->balance_after, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada mutasi wallet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
