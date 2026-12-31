@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Pembayaran {{ $payment->payment_code }}</h1>
        <a href="{{ route('admin.payments.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    @php $statusVal = $payment->status instanceof \BackedEnum ? $payment->status->value : $payment->status; @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4 text-sm">
                <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Informasi Pembayaran</h2>
                <dl class="grid grid-cols-2 gap-y-3">
                    <dt class="text-gray-500">Pembeli</dt><dd class="font-medium text-gray-900">{{ $payment->user?->name ?? '-' }}</dd>
                    <dt class="text-gray-500">Metode</dt><dd class="text-gray-900">{{ str_replace('_', ' ', ucfirst($payment->method)) }}</dd>
                    <dt class="text-gray-500">Total Tagihan</dt><dd class="font-bold text-emerald-700">Rp {{ number_format((float) $payment->grand_total, 0, ',', '.') }}</dd>
                    <dt class="text-gray-500">Status</dt><dd class="font-semibold uppercase text-xs">{{ str_replace('_', ' ', $statusVal) }}</dd>
                    <dt class="text-gray-500">Bank Pengirim</dt><dd class="text-gray-900">{{ $payment->sender_bank ?? '-' }}</dd>
                    <dt class="text-gray-500">Nama Pengirim</dt><dd class="text-gray-900">{{ $payment->sender_name ?? '-' }}</dd>
                    <dt class="text-gray-500">Batas Bayar</dt><dd class="text-gray-900">{{ $payment->payment_deadline?->format('d M Y H:i') ?? '-' }}</dd>
                    <dt class="text-gray-500">Diverifikasi Oleh</dt><dd class="text-gray-900">{{ $payment->verifier?->name ?? '-' }}</dd>
                </dl>
                @if ($payment->proof_path)
                    <div class="pt-3 border-t border-gray-100">
                        <p class="text-gray-500 mb-2">Bukti Transfer:</p>
                        <img src="{{ asset('storage/' . $payment->proof_path) }}" alt="Bukti transfer" class="rounded-lg border border-gray-200 max-h-72 object-cover">
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2 mb-3">Pesanan Terkait ({{ $payment->orders->count() }})</h2>
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach ($payment->orders as $order)
                        <li class="py-2 flex items-center justify-between">
                            <div>
                                <p class="font-mono text-xs font-semibold text-gray-900">{{ $order->invoice_number }}</p>
                                <p class="text-xs text-gray-500">{{ $order->store?->name ?? '-' }}</p>
                            </div>
                            <span class="font-medium text-gray-900">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Verifikasi Admin</h2>
            <form action="{{ route('admin.payments.update', $payment) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Keputusan</label>
                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="paid" @selected($statusVal === 'paid')>Setujui (Lunas)</option>
                        <option value="rejected" @selected($statusVal === 'rejected')>Tolak (Rejected)</option>
                    </select>
                </div>
                <div>
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan (Jika ditolak)</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3"
                              class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('rejection_reason', $payment->rejection_reason) }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Simpan Verifikasi</button>
            </form>
        </div>
    </div>
@endsection
