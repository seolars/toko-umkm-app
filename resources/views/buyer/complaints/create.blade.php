@extends('layouts.app')

@section('title', 'Ajukan Komplain')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ajukan Komplain Pesanan</h1>
        <a href="{{ route('buyer.complaints.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('buyer.complaints.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="order_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Pesanan <span class="text-red-500">*</span></label>
                <select id="order_id" name="order_id" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">-- Pilih Pesanan --</option>
                    @foreach ($orders as $order)
                        <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>{{ $order->invoice_number }} - Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori Masalah <span class="text-red-500">*</span></label>
                    <select id="category" name="category" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="damaged">Barang Rusak</option>
                        <option value="wrong_item">Barang Salah</option>
                        <option value="incomplete">Barang Kurang</option>
                        <option value="not_as_described">Tidak Sesuai Deskripsi</option>
                    </select>
                </div>
                <div>
                    <label for="desired_solution" class="block text-sm font-medium text-gray-700 mb-1">Solusi Diharapkan <span class="text-red-500">*</span></label>
                    <select id="desired_solution" name="desired_solution" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="refund">Pengembalian Dana</option>
                        <option value="return_and_refund">Retur & Pengembalian Dana</option>
                        <option value="replacement">Penggantian Barang</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Kronologi / Penjelasan <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="evidence" class="block text-sm font-medium text-gray-700 mb-1">Foto Bukti <span class="text-red-500">*</span></label>
                <input type="file" id="evidence" name="evidence" accept="image/*" required
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('buyer.complaints.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Kirim Komplain</button>
            </div>
        </form>
    </div>
@endsection
