@extends('layouts.app')

@section('title', 'Biaya Operasional')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Biaya Operasional Toko</h1>
            <p class="text-sm text-gray-500 mt-1">Catat pengeluaran operasional untuk perhitungan laba bersih yang akurat.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('seller.reports.excel', 'RPT-03') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-medium hover:bg-emerald-50 transition">
                Ekspor Excel
            </a>
            <a href="{{ route('seller.expenses.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
                + Catat Biaya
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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kategori</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Keterangan</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Nominal</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($expenses as $expense)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $expense->expense_date?->format('d M Y') }}</td>
                            <td class="px-6 py-4"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ ucfirst($expense->category) }}</span></td>
                            <td class="px-6 py-4 text-gray-900 max-w-xs truncate">{{ $expense->description }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-900">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('seller.expenses.show', $expense) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('seller.expenses.edit', $expense) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('seller.expenses.destroy', $expense) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan biaya ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada catatan biaya operasional.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($expenses, 'hasPages') && $expenses->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $expenses->links() }}</div>
        @endif
    </div>
@endsection
