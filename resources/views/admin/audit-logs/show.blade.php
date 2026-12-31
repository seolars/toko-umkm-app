@extends('layouts.app')

@section('title', 'Detail Log Audit')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Detail Log Audit #{{ $auditLog->id }}</h1>
        <a href="{{ route('admin.audit-logs.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Waktu</dt><dd class="text-gray-900">{{ $auditLog->created_at?->format('d M Y H:i:s') }}</dd></div>
            <div><dt class="text-gray-500">Aktor</dt><dd class="font-medium text-gray-900">{{ $auditLog->user?->name ?? 'System' }}</dd></div>
            <div><dt class="text-gray-500">Aksi</dt><dd class="font-mono text-indigo-700">{{ $auditLog->action }}</dd></div>
            <div><dt class="text-gray-500">IP Address</dt><dd class="font-mono text-gray-700">{{ $auditLog->ip_address ?? '-' }}</dd></div>
        </dl>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Nilai Sebelum</h3>
                <pre class="p-4 rounded-lg bg-gray-50 border border-gray-200 text-xs overflow-x-auto">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Nilai Sesudah</h3>
                <pre class="p-4 rounded-lg bg-gray-50 border border-gray-200 text-xs overflow-x-auto">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
    </div>
@endsection
