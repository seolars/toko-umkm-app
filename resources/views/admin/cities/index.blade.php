@extends('layouts.app')

@section('title', 'Kota & Zona Pengiriman')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kota & Zona Pengiriman</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola master kota/kabupaten dan kode zona ongkir TokoKita.</p>
        </div>
        <a href="{{ route('admin.cities.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Kota
        </a>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.cities.index') }}" class="mb-4 flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kota atau provinsi..."
               class="w-full max-w-sm rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <button type="submit" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-900">Cari</button>
        @if (request()->filled('search'))
            <a href="{{ route('admin.cities.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kota/Kabupaten</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Provinsi</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Kode Zona</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($cities as $city)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $city->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $city->province }}</td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-indigo-700">{{ $city->zone_code }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $city->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $city->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.cities.show', $city) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('admin.cities.edit', $city) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada data kota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($cities->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $cities->links() }}</div>
        @endif
    </div>
@endsection
