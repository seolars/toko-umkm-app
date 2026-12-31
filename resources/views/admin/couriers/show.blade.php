@extends('layouts.app')

@section('title', 'Detail Kurir')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Kurir: {{ $courier->name }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.couriers.edit', $courier) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('admin.couriers.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Kode</dt>
            <dd class="font-mono uppercase text-gray-900">{{ $courier->code }}</dd>
            <dt class="text-gray-500">Nama Kurir</dt>
            <dd class="font-medium text-gray-900">{{ $courier->name }}</dd>
            <dt class="text-gray-500">Jumlah Rute Tarif</dt>
            <dd class="text-gray-900">{{ $courier->shipping_rates_count }} rute</dd>
            <dt class="text-gray-500">Status</dt>
            <dd>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $courier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                    {{ $courier->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </dd>
        </dl>
    </div>
@endsection
