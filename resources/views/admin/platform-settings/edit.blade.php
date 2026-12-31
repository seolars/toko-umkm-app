@extends('layouts.app')

@section('title', 'Ubah Pengaturan Platform')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Ubah Pengaturan: {{ $platformSetting->key }}</h1>
        <a href="{{ route('admin.platform-settings.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('admin.platform-settings.update', $platformSetting) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kunci</label>
                <input type="text" value="{{ $platformSetting->key }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-50 font-mono text-sm text-gray-600">
            </div>

            <div>
                <label for="value" class="block text-sm font-medium text-gray-700 mb-1">Nilai <span class="text-red-500">*</span></label>
                <textarea id="value" name="value" rows="3" required
                          class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">{{ old('value', $platformSetting->value) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" id="description" name="description" value="{{ old('description', $platformSetting->description) }}"
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.platform-settings.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">Perbarui</button>
            </div>
        </form>
    </div>
@endsection
