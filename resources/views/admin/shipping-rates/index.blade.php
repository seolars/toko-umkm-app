@extends('layouts.app')

@section('title', 'Tarif Ongkos Kirim')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tarif Ongkos Kirim</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola tarif per kg antar kota untuk setiap kurir.</p>
        </div>
        <a href="{{ route('admin.shipping-rates.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Tarif
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kurir</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kota Asal</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kota Tujuan</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Tarif / kg</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Estimasi</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($shippingRates as $rate)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $rate->courier?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $rate->originCity?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $rate->destinationCity?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900">Rp {{ number_format((float) $rate->rate_per_kg, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-gray-600">{{ $rate->estimated_days }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.shipping-rates.show', $rate) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('admin.shipping-rates.edit', $rate) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('admin.shipping-rates.destroy', $rate) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tarif ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada data tarif ongkir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($shippingRates->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $shippingRates->links() }}</div>
        @endif
    </div>
@endsection
