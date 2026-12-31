@extends('layouts.app')

@section('title', 'Komplain Saya')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Komplain Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Riwayat pengajuan komplain/retur pesanan Anda.</p>
        </div>
        <a href="{{ route('buyer.complaints.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Ajukan Komplain
        </a>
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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kategori</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($complaints as $complaint)
                        @php $statusVal = $complaint->status instanceof \BackedEnum ? $complaint->status->value : $complaint->status; @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs text-gray-900">{{ $complaint->order?->invoice_number }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $complaint->store?->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ str_replace('_', ' ', ucfirst($complaint->category)) }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span></td>
                            <td class="px-6 py-4 text-right"><a href="{{ route('buyer.complaints.show', $complaint) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada pengajuan komplain.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($complaints->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $complaints->links() }}</div>
        @endif
    </div>
@endsection
