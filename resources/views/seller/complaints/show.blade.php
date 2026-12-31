@extends('layouts.app')

@section('title', 'Tanggapi Komplain')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Komplain #{{ $complaint->id }}</h1>
        <a href="{{ route('seller.complaints.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Detail Komplain</h2>
            <p class="text-sm text-gray-700">{{ $complaint->description }}</p>
            <div class="text-xs text-gray-500">Solusi diharapkan: <span class="font-semibold text-gray-800">{{ str_replace('_', ' ', $complaint->desired_solution) }}</span></div>
            @if ($complaint->evidence_path)
                <img src="{{ asset('storage/' . $complaint->evidence_path) }}" alt="Bukti komplain" class="rounded-lg border border-gray-200 max-h-64 object-cover">
            @endif
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Kirim Tanggapan</h2>
            <form action="{{ route('seller.complaints.update', $complaint) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Keputusan</label>
                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="seller_agreed">Setujui Solusi Pembeli</option>
                        <option value="escalated_to_admin">Eskalasi ke Admin</option>
                    </select>
                </div>
                <div>
                    <label for="seller_response" class="block text-sm font-medium text-gray-700 mb-1">Tanggapan <span class="text-red-500">*</span></label>
                    <textarea id="seller_response" name="seller_response" rows="3" required class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('seller_response', $complaint->seller_response) }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Kirim Tanggapan</button>
            </form>
        </div>
    </div>
@endsection
