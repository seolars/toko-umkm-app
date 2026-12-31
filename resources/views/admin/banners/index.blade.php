@extends('layouts.app')

@section('title', 'Banner Promo')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Banner Promo</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola banner promosi yang tampil di halaman beranda TokoKita.</p>
        </div>
        <a href="{{ route('admin.banners.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Banner
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Banner</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Judul</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Tautan Target</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Urutan</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($banners as $banner)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">
                                <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" class="h-12 w-24 object-cover rounded-md border border-gray-200">
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $banner->title }}</td>
                            <td class="px-6 py-4 text-gray-500 truncate max-w-xs">{{ $banner->target_url ?? '-' }}</td>
                            <td class="px-6 py-4 text-center text-gray-600">{{ $banner->sort_order }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.banners.show', $banner) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus banner ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada banner promo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($banners->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $banners->links() }}</div>
        @endif
    </div>
@endsection
