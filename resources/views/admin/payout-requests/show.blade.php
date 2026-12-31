@extends('layouts.app')

@section('title', 'Proses Pencairan Dana')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Detail Pencairan Dana #{{ $payoutRequest->id }}</h1>
        <a href="{{ route('admin.payout-requests.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    @php
        $statusVal = $payoutRequest->status instanceof \BackedEnum ? $payoutRequest->status->value : $payoutRequest->status;
        $bank = $payoutRequest->bank_snapshot ?? [];
    @endphp
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Informasi Pengajuan</h2>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-gray-500">Toko</dt><dd class="font-medium text-gray-900">{{ $payoutRequest->store?->name }}</dd>
                <dt class="text-gray-500">Nominal</dt><dd class="font-bold text-emerald-700">Rp {{ number_format((float) $payoutRequest->amount, 0, ',', '.') }}</dd>
                <dt class="text-gray-500">Bank</dt><dd class="text-gray-900">{{ $bank['bank_name'] ?? '-' }}</dd>
                <dt class="text-gray-500">No. Rekening</dt><dd class="font-mono text-gray-900">{{ $bank['bank_account_number'] ?? '-' }}</dd>
                <dt class="text-gray-500">Atas Nama</dt><dd class="text-gray-900">{{ $bank['bank_account_holder'] ?? '-' }}</dd>
                <dt class="text-gray-500">Status</dt><dd class="font-medium uppercase text-xs">{{ $statusVal }}</dd>
                <dt class="text-gray-500">Catatan</dt><dd class="text-gray-700">{{ $payoutRequest->notes ?? '-' }}</dd>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Keputusan Admin</h2>
            <form action="{{ route('admin.payout-requests.update', $payoutRequest) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Tindakan</label>
                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="approved">Setujui (Approved)</option>
                        <option value="rejected">Tolak (Rejected)</option>
                    </select>
                </div>
                <div>
                    <label for="transfer_proof" class="block text-sm font-medium text-gray-700 mb-1">Bukti Transfer (Opsional)</label>
                    <input type="file" id="transfer_proof" name="transfer_proof" accept="image/*,.pdf"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700">
                </div>
                <div>
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan (Wajib jika ditolak)</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('rejection_reason', $payoutRequest->rejection_reason) }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Keputusan</button>
            </form>
        </div>
    </div>
@endsection
