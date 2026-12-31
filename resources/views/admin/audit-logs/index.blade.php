@extends('layouts.app')

@section('title', 'Log Audit')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Log Audit Aktivitas</h1>
            <p class="text-sm text-gray-500 mt-1">Jejak audit append-only seluruh aktivitas krusial platform.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="action" value="{{ request('action') }}" placeholder="Cari aksi..."
                   class="rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-900">Cari</button>
        </form>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Waktu</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Aktor</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Aksi</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Entitas</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-600">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 text-gray-900">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-indigo-700">{{ $log->action }}</td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.audit-logs.show', $log) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada catatan log audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
