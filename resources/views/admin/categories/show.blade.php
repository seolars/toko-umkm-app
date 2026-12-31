@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-bold text-gray-900">Detail Kategori: {{ $category->name }}</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.edit', $category) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Ubah</a>
            <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Informasi Kategori</h2>
            <dl class="grid grid-cols-2 gap-y-3 text-sm">
                <dt class="text-gray-500">Nama</dt>
                <dd class="font-medium text-gray-900">{{ $category->name }}</dd>
                <dt class="text-gray-500">Slug</dt>
                <dd class="font-mono text-xs text-gray-700">{{ $category->slug }}</dd>
                <dt class="text-gray-500">Induk</dt>
                <dd class="text-gray-900">{{ $category->parent?->name ?? '-' }}</dd>
                <dt class="text-gray-500">Urutan</dt>
                <dd class="text-gray-900">{{ $category->sort_order }}</dd>
                <dt class="text-gray-500">Status</dt>
                <dd>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </dd>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-2">Subkategori ({{ $category->children->count() }})</h2>
            @if ($category->children->isNotEmpty())
                <ul class="divide-y divide-gray-100 text-sm">
                    @foreach ($category->children as $child)
                        <li class="py-2 flex items-center justify-between">
                            <span class="text-gray-800">{{ $child->name }}</span>
                            <a href="{{ route('admin.categories.show', $child) }}" class="text-emerald-600 hover:underline text-xs">Lihat</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-500">Tidak memiliki subkategori.</p>
            @endif
        </div>
    </div>
@endsection
