@extends('layouts.app')

@section('title', 'Ubah Voucher')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ubah Voucher: {{ $voucher->code }}</h1>
        <a href="{{ route('seller.vouchers.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('seller.vouchers.update', $voucher) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher <span class="text-red-500">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code', $voucher->code) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm uppercase focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="discount_type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon <span class="text-red-500">*</span></label>
                    <select id="discount_type" name="discount_type" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="percentage" @selected(old('discount_type', $voucher->discount_type) === 'percentage')>Persentase (%)</option>
                        <option value="fixed_amount" @selected(old('discount_type', $voucher->discount_type) === 'fixed_amount')>Nominal Tetap (Rp)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="value" class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon <span class="text-red-500">*</span></label>
                    <input type="number" id="value" name="value" value="{{ old('value', $voucher->value) }}" min="1" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="max_discount" class="block text-sm font-medium text-gray-700 mb-1">Maks. Diskon (Rp)</label>
                    <input type="number" id="max_discount" name="max_discount" value="{{ old('max_discount', $voucher->max_discount) }}" min="0"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="min_purchase" class="block text-sm font-medium text-gray-700 mb-1">Min. Belanja (Rp)</label>
                    <input type="number" id="min_purchase" name="min_purchase" value="{{ old('min_purchase', $voucher->min_purchase) }}" min="0"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="quota" class="block text-sm font-medium text-gray-700 mb-1">Kuota <span class="text-red-500">*</span></label>
                    <input type="number" id="quota" name="quota" value="{{ old('quota', $voucher->quota) }}" min="1" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="start_at" class="block text-sm font-medium text-gray-700 mb-1">Mulai <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at', $voucher->start_at?->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="end_at" class="block text-sm font-medium text-gray-700 mb-1">Berakhir <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="end_at" name="end_at" value="{{ old('end_at', $voucher->end_at?->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $voucher->is_active))
                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-sm text-gray-700">Aktifkan voucher ini</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('seller.vouchers.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Perbarui</button>
            </div>
        </form>
    </div>
@endsection
