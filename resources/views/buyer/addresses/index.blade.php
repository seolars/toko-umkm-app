@extends('layouts.app')

@section('title', 'Alamat Pengiriman')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Alamat Pengiriman</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola daftar alamat tujuan pengiriman pesanan Anda.</p>
        </div>
        <a href="{{ route('buyer.user-addresses.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Alamat
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($addresses as $address)
            <div class="bg-white rounded-xl border {{ $address->is_default ? 'border-emerald-400 ring-1 ring-emerald-200' : 'border-gray-200' }} shadow-sm p-5 flex flex-col justify-between gap-4">
                <div class="space-y-1 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-900">{{ $address->label }}</span>
                        @if ($address->is_default)
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Utama</span>
                        @endif
                    </div>
                    <p class="font-medium text-gray-800">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                    <p class="text-gray-600">{{ $address->address_line }}</p>
                    <p class="text-gray-500 text-xs">{{ $address->district }}, {{ $address->city?->name ?? $address->city_name }}, {{ $address->province }} {{ $address->postal_code }}</p>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 text-sm">
                    <a href="{{ route('buyer.user-addresses.edit', $address) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                    <form action="{{ route('buyer.user-addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500">
                Belum ada alamat pengiriman tersimpan.
            </div>
        @endforelse
    </div>
@endsection
