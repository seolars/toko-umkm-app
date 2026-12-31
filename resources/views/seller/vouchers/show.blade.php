@extends('layouts.app')

@section('title', 'Detail Voucher')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Voucher: {{ $voucher->code }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.vouchers.edit', $voucher) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('seller.vouchers.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Kode</dt><dd class="font-mono font-bold text-emerald-700">{{ $voucher->code }}</dd>
            <dt class="text-gray-500">Diskon</dt><dd class="text-gray-900">{{ $voucher->discount_type === 'percentage' ? $voucher->value . '%' : 'Rp ' . number_format((float) $voucher->value, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">Min. Belanja</dt><dd class="text-gray-900">Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">Total Terpakai</dt><dd class="text-gray-900">{{ $voucher->usages_count }} / {{ $voucher->quota }}</dd>
            <dt class="text-gray-500">Periode</dt><dd class="text-gray-900">{{ $voucher->start_at?->format('d M Y H:i') }} s/d {{ $voucher->end_at?->format('d M Y H:i') }}</dd>
            <dt class="text-gray-500">Status</dt><dd>{{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
        </dl>
    </div>
@endsection
