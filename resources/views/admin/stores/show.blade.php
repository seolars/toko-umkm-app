@extends('layouts.app')

@section('title', 'Detail Toko UMKM')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Detail Toko: {{ $store->name }}</h1>
        <a href="{{ route('admin.stores.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    @php
        $statusVal = $store->status instanceof \BackedEnum ? $store->status->value : $store->status;
    @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Profil Toko</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><dt class="text-gray-500">Pemilik</dt><dd class="font-medium text-gray-900">{{ $store->owner?->name }}</dd></div>
                <div><dt class="text-gray-500">Email</dt><dd class="text-gray-900">{{ $store->owner?->email }}</dd></div>
                <div><dt class="text-gray-500">Kota</dt><dd class="text-gray-900">{{ $store->city?->name ?? $store->city_name }}</dd></div>
                <div><dt class="text-gray-500">Kategori Utama</dt><dd class="text-gray-900">{{ $store->primaryCategory?->name ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Total Produk</dt><dd class="font-medium text-gray-900">{{ $store->products_count }}</dd></div>
                <div><dt class="text-gray-500">Total Pesanan</dt><dd class="font-medium text-gray-900">{{ $store->orders_count }}</dd></div>
                <div><dt class="text-gray-500">Rekening Bank</dt><dd class="text-gray-900">{{ $store->bank_name }} - {{ $store->bank_account_number }} ({{ $store->bank_account_holder }})</dd></div>
                <div><dt class="text-gray-500">Saldo Wallet</dt><dd class="font-semibold text-emerald-700">Rp {{ number_format((float) $store->wallet_balance, 0, ',', '.') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-500">Alamat</dt><dd class="text-gray-900">{{ $store->address }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-gray-500">Deskripsi</dt><dd class="text-gray-700">{{ $store->description }}</dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Moderasi Status</h2>
            <form action="{{ route('admin.stores.update', $store) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Toko</label>
                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (\App\Enums\StoreStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected($statusVal === $case->value)>{{ ucfirst($case->value) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan (Jika ditolak)</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('rejection_reason', $store->rejection_reason) }}</textarea>
                </div>
                <div>
                    <label for="suspension_reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan Penangguhan (Jika disuspend)</label>
                    <textarea id="suspension_reason" name="suspension_reason" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('suspension_reason', $store->suspension_reason) }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Perubahan Status</button>
            </form>
        </div>
    </div>
@endsection
