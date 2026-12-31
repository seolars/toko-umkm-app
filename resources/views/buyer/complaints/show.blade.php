@extends('layouts.app')

@section('title', 'Detail Komplain')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Detail Komplain #{{ $complaint->id }}</h1>
        <a href="{{ route('buyer.complaints.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    @php $statusVal = $complaint->status instanceof \BackedEnum ? $complaint->status->value : $complaint->status; @endphp
    <div class="max-w-3xl bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <span class="font-mono text-sm font-semibold text-gray-900">{{ $complaint->order?->invoice_number }}</span>
            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ str_replace('_', ' ', ucfirst($statusVal)) }}</span>
        </div>

        <p class="text-sm text-gray-700">{{ $complaint->description }}</p>

        @if ($complaint->evidence_path)
            <img src="{{ asset('storage/' . $complaint->evidence_path) }}" alt="Bukti komplain" class="rounded-lg border border-gray-200 max-h-72 object-cover">
        @endif

        @if ($complaint->seller_response)
            <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-sm">
                <p class="font-semibold text-emerald-800 mb-1">Tanggapan Penjual:</p>
                <p class="text-emerald-900">{{ $complaint->seller_response }}</p>
            </div>
        @endif
    </div>
@endsection
