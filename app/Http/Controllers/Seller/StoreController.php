<?php

/**
 * Tujuan file: Controller pengelolaan profil toko UMKM oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreRegisterRequest;
use App\Models\Category;
use App\Models\City;
use App\Services\StoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function __construct(
        private readonly StoreService $storeService,
    ) {}

    /**
     * Menampilkan profil toko milik penjual yang sedang masuk.
     */
    public function show(Request $request): View
    {
        $store = $request->user()->store?->load(['city', 'primaryCategory']);

        return view('seller.store.show', compact('store'));
    }

    /**
     * Menampilkan form pendaftaran atau pembaruan profil toko.
     */
    public function edit(Request $request): View
    {
        $store = $request->user()->store;
        $categories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('name')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();

        return view('seller.store.edit', compact('store', 'categories', 'cities'));
    }

    /**
     * Menyimpan pendaftaran toko baru atau memperbarui profil toko melalui StoreService.
     */
    public function update(StoreRegisterRequest $request): RedirectResponse
    {
        $result = $this->storeService->saveProfile(
            user: $request->user(),
            data: $request->validated(),
            isOpen: $request->boolean('is_open', true),
            logo: $request->file('logo'),
            banner: $request->file('banner'),
        );

        return redirect()
            ->route('seller.store.show')
            ->with('success', $result['message']);
    }
}
