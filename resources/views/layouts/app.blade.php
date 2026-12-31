<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'TokoKita') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;
        $isSeller = $user?->isSeller() ?? false;
        $isBuyer = $user?->isBuyer() ?? false;
        $hasSidebar = $isAdmin || $isSeller;
    @endphp
    <body class="font-sans antialiased bg-gray-50 text-gray-800" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex flex-col">
            <!-- Navigasi Atas -->
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
                <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Kiri: Tombol Sidebar (Mobile) & Brand TokoKita -->
                        <div class="flex items-center gap-3">
                            @if ($hasSidebar)
                                <button
                                    type="button"
                                    @click="sidebarOpen = !sidebarOpen"
                                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                    aria-label="Buka menu sidebar"
                                >
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </button>
                            @endif

                            <a href="{{ url('/') }}" class="flex items-center gap-2">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-lg shadow-sm">
                                    T
                                </span>
                                <span class="text-xl font-bold tracking-tight text-gray-900">
                                    Toko<span class="text-emerald-600">Kita</span>
                                </span>
                            </a>

                            @auth
                                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $isAdmin ? 'bg-indigo-100 text-indigo-800' : ($isSeller ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $isAdmin ? 'Admin' : ($isSeller ? 'Penjual' : 'Pembeli') }}
                                </span>
                            @endauth
                        </div>

                        <!-- Tengah: Menu Navigasi Atas Sesuai Peran -->
                        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                            <a href="{{ route('dashboard') }}"
                               class="{{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                Dashboard
                            </a>

                            @if ($isAdmin)
                                <a href="{{ route('admin.stores.index') }}"
                                   class="{{ request()->routeIs('admin.stores.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Toko UMKM
                                </a>
                                <a href="{{ route('admin.payout-requests.index') }}"
                                   class="{{ request()->routeIs('admin.payout-requests.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Payout
                                </a>
                                <a href="{{ route('admin.audit-logs.index') }}"
                                   class="{{ request()->routeIs('admin.audit-logs.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Log Audit
                                </a>
                            @elseif ($isSeller)
                                <a href="{{ route('seller.products.index') }}"
                                   class="{{ request()->routeIs('seller.products.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Produk
                                </a>
                                <a href="{{ route('seller.orders.index') }}"
                                   class="{{ request()->routeIs('seller.orders.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Pesanan
                                </a>
                                <a href="{{ route('seller.wallet.index') }}"
                                   class="{{ request()->routeIs('seller.wallet.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Wallet
                                </a>
                            @elseif ($isBuyer)
                                <a href="{{ route('buyer.cart-items.index') }}"
                                   class="{{ request()->routeIs('buyer.cart-items.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Keranjang
                                </a>
                                <a href="{{ route('buyer.wishlists.index') }}"
                                   class="{{ request()->routeIs('buyer.wishlists.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Wishlist
                                </a>
                                <a href="{{ route('buyer.orders.index') }}"
                                   class="{{ request()->routeIs('buyer.orders.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Pesanan Saya
                                </a>
                                <a href="{{ route('buyer.user-addresses.index') }}"
                                   class="{{ request()->routeIs('buyer.user-addresses.*') ? 'text-emerald-600' : 'text-gray-600 hover:text-emerald-600' }} transition">
                                    Alamat
                                </a>
                            @endif
                        </nav>

                        <!-- Kanan: Dropdown Profil / Tombol Auth -->
                        <div class="flex items-center gap-3">
                            @auth
                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 text-sm leading-4 font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                                            <span class="hidden sm:inline max-w-[140px] truncate">{{ $user->name }}</span>
                                            <span class="sm:hidden">{{ \Illuminate\Support\Str::limit($user->name, 10) }}</span>
                                            <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <div class="px-4 py-2 border-b border-gray-100">
                                            <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                                        </div>

                                        <x-dropdown-link :href="route('profile.edit')">
                                            Profil Saya
                                        </x-dropdown-link>

                                        @if ($isBuyer)
                                            <x-dropdown-link :href="route('buyer.complaints.index')">
                                                Komplain Saya
                                            </x-dropdown-link>
                                            <x-dropdown-link :href="route('buyer.reviews.index')">
                                                Ulasan Saya
                                            </x-dropdown-link>
                                        @endif

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link :href="route('logout')"
                                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                                Keluar
                                            </x-dropdown-link>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-emerald-600 transition">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition">
                                    Daftar
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <!-- Body Wrapper: Sidebar + Konten Utama -->
            <div class="flex flex-1">
                @if ($hasSidebar)
                    <!-- Backdrop Sidebar Mobile -->
                    <div
                        x-show="sidebarOpen"
                        x-transition.opacity
                        @click="sidebarOpen = false"
                        class="fixed inset-0 z-20 bg-gray-900/50 lg:hidden"
                        style="display: none;"
                    ></div>

                    <!-- Sidebar Admin / Penjual -->
                    <aside
                        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                        class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform lg:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col pt-16 lg:pt-0"
                    >
                        <div class="p-4 flex-1 overflow-y-auto space-y-1">
                            <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
                                {{ $isAdmin ? 'Menu Admin' : 'Menu Toko UMKM' }}
                            </p>

                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                <span>Dashboard</span>
                            </a>

                            @if ($isAdmin)
                                @php
                                    $adminMenus = [
                                        ['label' => 'Kategori Produk', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
                                        ['label' => 'Kota & Zona', 'route' => 'admin.cities.index', 'match' => 'admin.cities.*'],
                                        ['label' => 'Banner Promo', 'route' => 'admin.banners.index', 'match' => 'admin.banners.*'],
                                        ['label' => 'Kurir & Ekspedisi', 'route' => 'admin.couriers.index', 'match' => 'admin.couriers.*'],
                                        ['label' => 'Tarif Ongkir', 'route' => 'admin.shipping-rates.index', 'match' => 'admin.shipping-rates.*'],
                                        ['label' => 'Pembayaran', 'route' => 'admin.payments.index', 'match' => 'admin.payments.*'],
                                        ['label' => 'Toko UMKM', 'route' => 'admin.stores.index', 'match' => 'admin.stores.*'],
                                        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'match' => 'admin.users.*'],
                                        ['label' => 'Pencairan Dana', 'route' => 'admin.payout-requests.index', 'match' => 'admin.payout-requests.*'],
                                        ['label' => 'Pengaturan Platform', 'route' => 'admin.platform-settings.index', 'match' => 'admin.platform-settings.*'],
                                        ['label' => 'Log Audit', 'route' => 'admin.audit-logs.index', 'match' => 'admin.audit-logs.*'],
                                        ['label' => 'Analisis Ulasan', 'route' => 'admin.review-analytics.index', 'match' => 'admin.review-analytics.*'],
                                        ['label' => 'Performa Penjual', 'route' => 'admin.seller-performance.index', 'match' => 'admin.seller-performance.*'],
                                        ['label' => 'Laporan PDF', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
                                    ];
                                @endphp
                                @foreach ($adminMenus as $menu)
                                    <a href="{{ route($menu['route']) }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($menu['match']) ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <span>{{ $menu['label'] }}</span>
                                    </a>
                                @endforeach
                            @elseif ($isSeller)
                                @php
                                    $sellerMenus = [
                                        ['label' => 'Profil Toko', 'route' => 'seller.store.show', 'match' => 'seller.store.*'],
                                        ['label' => 'Produk', 'route' => 'seller.products.index', 'match' => 'seller.products.*'],
                                        ['label' => 'Varian Produk', 'route' => 'seller.product-variants.index', 'match' => 'seller.product-variants.*'],
                                        ['label' => 'Mutasi Stok', 'route' => 'seller.stock-movements.index', 'match' => 'seller.stock-movements.*'],
                                        ['label' => 'Voucher Promo', 'route' => 'seller.vouchers.index', 'match' => 'seller.vouchers.*'],
                                        ['label' => 'Pesanan Masuk', 'route' => 'seller.orders.index', 'match' => 'seller.orders.*'],
                                        ['label' => 'Komplain', 'route' => 'seller.complaints.index', 'match' => 'seller.complaints.*'],
                                        ['label' => 'Biaya Operasional', 'route' => 'seller.expenses.index', 'match' => 'seller.expenses.*'],
                                        ['label' => 'Saldo & Payout', 'route' => 'seller.wallet.index', 'match' => 'seller.wallet.*'],
                                        ['label' => 'Laporan PDF', 'route' => 'seller.reports.index', 'match' => 'seller.reports.*'],
                                    ];
                                @endphp
                                @foreach ($sellerMenus as $menu)
                                    <a href="{{ route($menu['route']) }}"
                                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($menu['match']) ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                                        <span>{{ $menu['label'] }}</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </aside>
                @endif

                <!-- Area Konten Utama -->
                <div class="flex-1 flex flex-col min-w-0">
                    <!-- Header Halaman Opsional -->
                    @if (isset($header))
                        <div class="bg-white border-b border-gray-200">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </div>
                    @elseif (View::hasSection('header'))
                        <div class="bg-white border-b border-gray-200">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                @yield('header')
                            </div>
                        </div>
                    @endif

                    <!-- Notifikasi Flash Message -->
                    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2">
                        @foreach (['success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                   'error' => 'bg-red-50 border-red-200 text-red-800',
                                   'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
                                   'info' => 'bg-blue-50 border-blue-200 text-blue-800'] as $type => $classes)
                            @if (session($type))
                                <div x-data="{ show: true }" x-show="show" role="alert"
                                     class="flex items-center justify-between gap-4 px-4 py-3 border rounded-lg text-sm {{ $classes }}">
                                    <span>{{ session($type) }}</span>
                                    <button type="button" @click="show = false" class="opacity-70 hover:opacity-100 font-bold" aria-label="Tutup notifikasi">
                                        &times;
                                    </button>
                                </div>
                            @endif
                        @endforeach

                        @if ($errors->any())
                            <div x-data="{ show: true }" x-show="show" role="alert"
                                 class="px-4 py-3 border rounded-lg text-sm bg-red-50 border-red-200 text-red-800">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold">Terdapat beberapa kesalahan input:</span>
                                    <button type="button" @click="show = false" class="opacity-70 hover:opacity-100 font-bold" aria-label="Tutup peringatan">
                                        &times;
                                    </button>
                                </div>
                                <ul class="mt-1 list-disc list-inside space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <!-- Konten Halaman -->
                    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                        {{ $slot ?? '' }}
                        @yield('content')
                    </main>

                    <!-- Footer -->
                    <footer class="bg-white border-t border-gray-200 mt-auto">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
                            <p>&copy; {{ date('Y') }} <span class="font-semibold text-gray-700">TokoKita</span>. Platform E-Commerce UMKM Indonesia.</p>
                            <div class="flex items-center gap-4">
                                <a href="{{ url('/') }}" class="hover:text-emerald-600 transition">Beranda</a>
                                <a href="{{ route('dashboard') }}" class="hover:text-emerald-600 transition">Dashboard</a>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
