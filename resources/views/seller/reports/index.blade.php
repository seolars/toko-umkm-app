@extends('layouts.app')

@section('title', 'Laporan PDF & Excel Toko')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Pusat Laporan PDF Toko UMKM</h1>
        <p class="text-sm text-gray-500 mt-1">Pilih rentang tanggal lalu cetak laporan RPT-01 s.d. RPT-09 dalam format PDF atau Excel (.xlsx).</p>
    </div>
@endsection

@section('content')
    <div x-data="{ startDate: '{{ now()->subDays(30)->toDateString() }}', endDate: '{{ now()->toDateString() }}' }" class="space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl">
                <div>
                    <label for="start_date" class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                    <input type="date" id="start_date" x-model="startDate"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-medium text-gray-600 mb-1">Tanggal Selesai</label>
                    <input type="date" id="end_date" x-model="endDate"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($catalog as $code => $title)
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between gap-4">
                    <div>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">{{ $code }}</span>
                        <h3 class="font-semibold text-gray-900 mt-2 text-sm">{{ $title }}</h3>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a :href="'{{ route('seller.reports.pdf', $code) }}?start_date=' + startDate + '&end_date=' + endDate"
                           target="_blank"
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition">
                            Cetak PDF
                        </a>
                        @if ($code !== 'RPT-01')
                            <a :href="'{{ route('seller.reports.excel', $code) }}?start_date=' + startDate + '&end_date=' + endDate"
                               class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition">
                                Ekspor Excel
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
