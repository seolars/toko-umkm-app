@extends('layouts.app')

@section('title', 'Detail Banner')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Banner: {{ $banner->title }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.banners.edit', $banner) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('admin.banners.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" class="w-full max-h-80 object-cover border-b border-gray-200">
        <div class="p-6 space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Judul</span>
                <span class="font-medium text-gray-900">{{ $banner->title }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Tautan Target</span>
                <span class="text-emerald-600">{{ $banner->target_url ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Urutan</span>
                <span class="text-gray-900">{{ $banner->sort_order }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                    {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>
    </div>
@endsection
