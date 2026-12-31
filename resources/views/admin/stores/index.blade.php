@extends('layouts.app')

@section('title', 'Kelola Toko UMKM')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Toko UMKM</h1>
            <p class="text-sm text-gray-500 mt-1">Verifikasi dan moderasi seluruh toko UMKM yang terdaftar.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                @foreach (['pending' => 'Menunggu', 'active' => 'Aktif', 'rejected' => 'Ditolak', 'suspended' => 'Ditangguhkan'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Toko</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Pemilik</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kota</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Saldo Wallet</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($stores as $store)
                        @php
                            $statusVal = $store->status instanceof \BackedEnum ? $store->status->value : $store->status;
                            $badge = match ($statusVal) {
                                'active' => 'bg-emerald-100 text-emerald-800',
                                'pending' => 'bg-amber-100 text-amber-800',
                                'rejected', 'suspended' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $store->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $store->owner?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $store->city?->name ?? $store->city_name }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                                    {{ ucfirst($statusVal) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-900">Rp {{ number_format((float) $store->wallet_balance, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.stores.show', $store) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Detail & Moderasi</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada toko UMKM terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($stores->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $stores->links() }}</div>
        @endif
    </div>
@endsection
