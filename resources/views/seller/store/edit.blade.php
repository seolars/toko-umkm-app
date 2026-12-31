@extends('layouts.app')

@section('title', 'Pengaturan Profil Toko')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ $store ? 'Ubah Profil Toko' : 'Daftarkan Toko UMKM' }}</h1>
        <a href="{{ route('seller.store.show') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('seller.store.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Toko <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $store?->name) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="primary_category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori Utama</label>
                    <select id="primary_category_id" name="primary_category_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('primary_category_id', $store?->primary_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Toko <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="3" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $store?->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="city_id" class="block text-sm font-medium text-gray-700 mb-1">Kota <span class="text-red-500">*</span></label>
                    <select id="city_id" name="city_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Pilih Kota --</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(old('city_id', $store?->city_id) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="operating_hours" class="block text-sm font-medium text-gray-700 mb-1">Jam Operasional</label>
                    <input type="text" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $store?->operating_hours) }}" placeholder="08:00 - 17:00"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea id="address" name="address" rows="2" required
                          class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('address', $store?->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-gray-100 pt-4">
                <div>
                    <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Bank <span class="text-red-500">*</span></label>
                    <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $store?->bank_name) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="bank_account_number" class="block text-sm font-medium text-gray-700 mb-1">No. Rekening <span class="text-red-500">*</span></label>
                    <input type="text" id="bank_account_number" name="bank_account_number" value="{{ old('bank_account_number', $store?->bank_account_number) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="bank_account_holder" class="block text-sm font-medium text-gray-700 mb-1">Atas Nama <span class="text-red-500">*</span></label>
                    <input type="text" id="bank_account_holder" name="bank_account_holder" value="{{ old('bank_account_holder', $store?->bank_account_holder) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo Toko</label>
                    <input type="file" id="logo" name="logo" accept="image/*" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
                </div>
                <div>
                    <label for="banner" class="block text-sm font-medium text-gray-700 mb-1">Banner Toko</label>
                    <input type="file" id="banner" name="banner" accept="image/*" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_open" value="0">
                <input type="checkbox" id="is_open" name="is_open" value="1" @checked(old('is_open', $store?->is_open ?? true))
                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_open" class="text-sm text-gray-700">Toko sedang buka menerima pesanan</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('seller.store.show') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Profil</button>
            </div>
        </form>
    </div>
@endsection
