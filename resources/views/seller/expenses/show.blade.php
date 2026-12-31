@extends('layouts.app')

@section('title', 'Detail Biaya Operasional')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Biaya Operasional</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.expenses.edit', $expense) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('seller.expenses.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Tanggal</dt><dd class="text-gray-900">{{ $expense->expense_date?->format('d M Y') }}</dd>
            <dt class="text-gray-500">Kategori</dt><dd class="uppercase text-xs font-semibold text-gray-800">{{ $expense->category }}</dd>
            <dt class="text-gray-500">Nominal</dt><dd class="font-bold text-gray-900">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</dd>
            <dt class="text-gray-500">Keterangan</dt><dd class="text-gray-700">{{ $expense->description }}</dd>
        </dl>
        @if ($expense->receipt_path)
            <div class="pt-4 border-t border-gray-100">
                <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank" class="text-sm font-medium text-emerald-600 hover:underline">Lihat Bukti Nota &rarr;</a>
            </div>
        @endif
    </div>
@endsection
