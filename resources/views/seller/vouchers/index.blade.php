@extends('layouts.app')

@section('title', 'Voucher Promo')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Voucher Promo Toko</h1>
            <p class="text-sm text-gray-500 mt-1">Buat kode diskon untuk menarik lebih banyak pembeli.</p>
        </div>
        <a href="{{ route('seller.vouchers.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Voucher
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kode</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Diskon</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Kuota</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Periode</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($vouchers as $voucher)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono font-semibold text-emerald-700">{{ $voucher->code }}</td>
                            <td class="px-6 py-4 text-gray-900">
                                {{ $voucher->discount_type === 'percentage' ? $voucher->value . '%' : 'Rp ' . number_format((float) $voucher->value, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center text-gray-700">{{ $voucher->used_count }} / {{ $voucher->quota }}</td>
                            <td class="px-6 py-4 text-gray-600 text-xs">{{ $voucher->start_at?->format('d M Y') }} - {{ $voucher->end_at?->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $voucher->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('seller.vouchers.show', $voucher) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('seller.vouchers.edit', $voucher) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('seller.vouchers.destroy', $voucher) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada voucher promo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($vouchers, 'hasPages') && $vouchers->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $vouchers->links() }}</div>
        @endif
    </div>
@endsection
