@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Mutasi Stok</h1>
            <p class="text-sm text-gray-500 mt-1">Catatan kronologis keluar masuk stok produk toko Anda.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('seller.reports.excel', 'RPT-06') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-medium hover:bg-emerald-50 transition">
                Ekspor Excel
            </a>
            <a href="{{ route('seller.stock-movements.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
                + Sesuaikan Stok
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Waktu</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Produk</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Tipe</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Perubahan</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Sebelum &rarr; Sesudah</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($movements as $move)
                        @php $typeVal = $move->type instanceof \BackedEnum ? $move->type->value : $move->type; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $move->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $move->product?->name }}{{ $move->variant ? ' - ' . $move->variant->name : '' }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">{{ $typeVal }}</span></td>
                            <td class="px-6 py-4 text-right font-semibold {{ $move->qty_change >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $move->qty_change >= 0 ? '+' : '' }}{{ $move->qty_change }}
                            </td>
                            <td class="px-6 py-4 text-right text-gray-600">{{ $move->stock_before }} &rarr; {{ $move->stock_after }}</td>
                            <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $move->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada riwayat mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($movements, 'hasPages') && $movements->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $movements->links() }}</div>
        @endif
    </div>
@endsection
