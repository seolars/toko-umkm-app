@extends('layouts.app')

@section('title', 'Kurir & Ekspedisi')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kurir & Ekspedisi</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola daftar ekspedisi pengiriman yang tersedia di TokoKita.</p>
        </div>
        <a href="{{ route('admin.couriers.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
            + Tambah Kurir
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kode</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Kurir</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($couriers as $courier)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs uppercase text-gray-700">{{ $courier->code }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $courier->name }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $courier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $courier->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.couriers.show', $courier) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                <a href="{{ route('admin.couriers.edit', $courier) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                                <form action="{{ route('admin.couriers.destroy', $courier) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kurir ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada data kurir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($couriers->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $couriers->links() }}</div>
        @endif
    </div>
@endsection
