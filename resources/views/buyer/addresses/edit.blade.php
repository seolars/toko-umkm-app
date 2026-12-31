@extends('layouts.app')

@section('title', 'Ubah Alamat')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ubah Alamat Pengiriman</h1>
        <a href="{{ route('buyer.user-addresses.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('buyer.user-addresses.update', $userAddress) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="label" class="block text-sm font-medium text-gray-700 mb-1">Label Alamat <span class="text-red-500">*</span></label>
                    <input type="text" id="label" name="label" value="{{ old('label', $userAddress->label) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                    <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $userAddress->recipient_name) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $userAddress->phone) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="city_id" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten <span class="text-red-500">*</span></label>
                    <select id="city_id" name="city_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('city_id', $userAddress->city_id) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="province" class="block text-sm font-medium text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                    <input type="text" id="province" name="province" value="{{ old('province', $userAddress->province) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="district" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                    <input type="text" id="district" name="district" value="{{ old('district', $userAddress->district) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos <span class="text-red-500">*</span></label>
                    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $userAddress->postal_code) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="address_line" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea id="address_line" name="address_line" rows="3" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('address_line', $userAddress->address_line) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_default" value="0">
                <input type="checkbox" id="is_default" name="is_default" value="1" @checked(old('is_default', $userAddress->is_default))
                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_default" class="text-sm text-gray-700">Jadikan alamat utama</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('buyer.user-addresses.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Perbarui Alamat</button>
            </div>
        </form>
    </div>
@endsection
