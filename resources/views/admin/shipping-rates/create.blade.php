@extends('layouts.app')

@section('title', 'Tambah Tarif Ongkir')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Tarif Ongkos Kirim</h1>
        <a href="{{ route('admin.shipping-rates.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('admin.shipping-rates.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="courier_id" class="block text-sm font-medium text-gray-700 mb-1">Kurir <span class="text-red-500">*</span></label>
                <select id="courier_id" name="courier_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <option value="">-- Pilih Kurir --</option>
                    @foreach ($couriers as $courier)
                        <option value="{{ $courier->id }}" @selected(old('courier_id') == $courier->id)>{{ $courier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="origin_zone" class="block text-sm font-medium text-gray-700 mb-1">Kota Asal <span class="text-red-500">*</span></label>
                    <select id="origin_zone" name="origin_zone" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <option value="">-- Pilih Kota Asal --</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('origin_zone') == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="destination_zone" class="block text-sm font-medium text-gray-700 mb-1">Kota Tujuan <span class="text-red-500">*</span></label>
                    <select id="destination_zone" name="destination_zone" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <option value="">-- Pilih Kota Tujuan --</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('destination_zone') == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="rate_per_kg" class="block text-sm font-medium text-gray-700 mb-1">Tarif per kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="rate_per_kg" name="rate_per_kg" value="{{ old('rate_per_kg') }}" min="0" step="100" required
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                </div>
                <div>
                    <label for="estimated_days" class="block text-sm font-medium text-gray-700 mb-1">Estimasi Hari <span class="text-red-500">*</span></label>
                    <input type="text" id="estimated_days" name="estimated_days" value="{{ old('estimated_days') }}" placeholder="contoh: 2-3 Hari" required
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_fallback" value="0">
                <input type="checkbox" id="is_fallback" name="is_fallback" value="1" @checked(old('is_fallback', false))
                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_fallback" class="text-sm text-gray-700">Jadikan tarif fallback</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.shipping-rates.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan</button>
            </div>
        </form>
    </div>
@endsection
