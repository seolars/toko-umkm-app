@extends('layouts.app')

@section('title', 'Pengaturan Platform')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan Platform</h1>
        <p class="text-sm text-gray-500 mt-1">Konfigurasi global komisi, minimal payout, dan informasi rekening escrow.</p>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Kunci</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nilai</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Deskripsi</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($settings as $setting)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs text-gray-800">{{ $setting->key }}</td>
                            <td class="px-6 py-4 text-gray-900 font-medium break-all max-w-xs">{{ $setting->value }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $setting->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.platform-settings.edit', $setting) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Ubah</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada pengaturan platform.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
