@extends('layouts.app')

@section('title', 'Detail Tarif Ongkir')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Tarif Ongkos Kirim</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.shipping-rates.edit', $shippingRate) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('admin.shipping-rates.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Kurir</dt>
            <dd class="font-medium text-gray-900">{{ $shippingRate->courier?->name ?? '-' }}</dd>
            <dt class="text-gray-500">Kota Asal</dt>
            <dd class="text-gray-900">{{ $shippingRate->originCity?->name ?? '-' }}</dd>
            <dt class="text-gray-500">Kota Tujuan</dt>
            <dd class="text-gray-900">{{ $shippingRate->destinationCity?->name ?? '-' }}</dd>
            <dt class="text-gray-500">Tarif per kg</dt>
            <dd class="font-semibold text-gray-900">Rp {{ number_format((float) $shippingRate->rate_per_kg, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">Estimasi Hari</dt>
            <dd class="text-gray-900">{{ $shippingRate->estimated_days }}</dd>
            <dt class="text-gray-500">Tarif Fallback</dt>
            <dd class="text-gray-900">{{ $shippingRate->is_fallback ? 'Ya' : 'Tidak' }}</dd>
        </dl>
    </div>
@endsection
