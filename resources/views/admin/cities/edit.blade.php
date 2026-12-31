@extends('layouts.app')

@section('title', 'Ubah Kota')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ubah Kota: {{ $city->name }}</h1>
        <a href="{{ route('admin.cities.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('admin.cities.update', $city) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="province" class="block text-sm font-medium text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                <input type="text" id="province" name="province" value="{{ old('province', $city->province) }}" required
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kota/Kabupaten <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $city->name) }}" required
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div>
                <label for="zone_code" class="block text-sm font-medium text-gray-700 mb-1">Kode Zona <span class="text-red-500">*</span></label>
                <input type="text" id="zone_code" name="zone_code" value="{{ old('zone_code', $city->zone_code) }}" required
                       class="w-full rounded-lg border-gray-300 text-sm uppercase focus:border-emerald-500 focus:ring-emerald-500">
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $city->is_active))
                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-sm text-gray-700">Aktifkan kota ini</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.cities.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Perbarui</button>
            </div>
        </form>
    </div>
@endsection
