@extends('layouts.app')

@section('title', 'Profil Toko')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Profil Toko UMKM</h1>
        <a href="{{ route('seller.store.edit') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
            {{ $store ? 'Ubah Profil Toko' : 'Daftarkan Toko' }}
        </a>
    </div>
@endsection

@section('content')
    @if (! $store)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 text-center">
            <h2 class="text-lg font-semibold text-gray-900">Anda belum mendaftarkan toko UMKM</h2>
            <p class="text-sm text-gray-500 mt-1">Lengkapi data toko dan rekening bank untuk mulai berjualan di TokoKita.</p>
            <a href="{{ route('seller.store.edit') }}" class="mt-4 inline-flex items-center px-5 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">Daftarkan Toko Sekarang</a>
        </div>
    @else
        @php $statusVal = $store->status instanceof \BackedEnum ? $store->status->value : $store->status; @endphp
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            @if ($store->banner_path)
                <img src="{{ asset('storage/' . $store->banner_path) }}" alt="{{ $store->name }}" class="w-full h-48 object-cover border-b border-gray-200">
            @endif
            <div class="p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if ($store->logo_path)
                            <img src="{{ asset('storage/' . $store->logo_path) }}" alt="{{ $store->name }}" class="h-16 w-16 rounded-xl object-cover border border-gray-200">
                        @endif
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">{{ $store->name }}</h2>
                            <p class="text-sm text-gray-500">{{ $store->city?->name ?? $store->city_name }} &middot; {{ $store->primaryCategory?->name ?? 'Umum' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">{{ ucfirst($statusVal) }}</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $store->is_open ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $store->is_open ? 'Buka' : 'Tutup' }}
                        </span>
                    </div>
                </div>

                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm border-t border-gray-100 pt-4">
                    <div><dt class="text-gray-500">Alamat</dt><dd class="text-gray-900">{{ $store->address }}</dd></div>
                    <div><dt class="text-gray-500">Jam Operasional</dt><dd class="text-gray-900">{{ $store->operating_hours ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Rekening Pencairan</dt><dd class="text-gray-900">{{ $store->bank_name }} - {{ $store->bank_account_number }} ({{ $store->bank_account_holder }})</dd></div>
                    <div><dt class="text-gray-500">Saldo Wallet</dt><dd class="font-bold text-emerald-700">Rp {{ number_format((float) $store->wallet_balance, 0, ',', '.') }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-gray-500">Deskripsi</dt><dd class="text-gray-700">{{ $store->description }}</dd></div>
                </dl>
            </div>
        </div>
    @endif
@endsection
