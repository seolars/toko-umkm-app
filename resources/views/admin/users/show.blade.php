@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Detail Pengguna: {{ $user->name }}</h1>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    @php $roleVal = $user->role instanceof \BackedEnum ? $user->role->value : $user->role; @endphp
    <div class="max-w-2xl bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-900">{{ $user->name }}</dd>
            <dt class="text-gray-500">Email</dt><dd class="text-gray-900">{{ $user->email }}</dd>
            <dt class="text-gray-500">Telepon</dt><dd class="text-gray-900">{{ $user->phone }}</dd>
            <dt class="text-gray-500">Peran</dt><dd class="uppercase text-xs font-semibold text-indigo-700">{{ $roleVal }}</dd>
            <dt class="text-gray-500">Status</dt><dd>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
            <dt class="text-gray-500">Total Pesanan</dt><dd class="text-gray-900">{{ $user->orders_count }}</dd>
            @if ($user->store)
                <dt class="text-gray-500">Toko UMKM</dt>
                <dd><a href="{{ route('admin.stores.show', $user->store) }}" class="text-emerald-600 hover:underline">{{ $user->store->name }}</a></dd>
            @endif
        </dl>
    </div>
@endsection
