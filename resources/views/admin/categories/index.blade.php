@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kategori Produk</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola hierarki kategori global produk UMKM.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Kategori
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Induk</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Slug</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Urutan</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $category->parent?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $category->slug }}</td>
                            <td class="px-6 py-4 text-center text-gray-600">{{ $category->sort_order }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.categories.show', $category) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
