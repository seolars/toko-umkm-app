<?php

/**
 * Tujuan file: Resource Controller manajemen tarif ongkos kirim antar kota oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShippingRateRequest;
use App\Http\Requests\Admin\UpdateShippingRateRequest;
use App\Models\City;
use App\Models\Courier;
use App\Models\ShippingRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShippingRateController extends Controller
{
    /**
     * Menampilkan daftar tarif ongkos kirim.
     */
    public function index(): View
    {
        $shippingRates = ShippingRate::with(['courier', 'originCity', 'destinationCity'])
            ->paginate(25);

        return view('admin.shipping-rates.index', compact('shippingRates'));
    }

    /**
     * Menampilkan form tambah tarif ongkir baru.
     */
    public function create(): View
    {
        $couriers = Courier::where('is_active', true)->orderBy('name')->get();
        $cities = City::where('is_active', true)->orderBy('name')->get();

        return view('admin.shipping-rates.create', compact('couriers', 'cities'));
    }

    /**
     * Menyimpan tarif ongkir baru.
     */
    public function store(StoreShippingRateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_fallback'] = $request->boolean('is_fallback', false);

        ShippingRate::create($data);

        return redirect()
            ->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail tarif ongkir.
     */
    public function show(ShippingRate $shippingRate): View
    {
        $shippingRate->load(['courier', 'originCity', 'destinationCity']);

        return view('admin.shipping-rates.show', compact('shippingRate'));
    }

    /**
     * Menampilkan form ubah tarif ongkir.
     */
    public function edit(ShippingRate $shippingRate): View
    {
        $shippingRate->load(['courier', 'originCity', 'destinationCity']);

        return view('admin.shipping-rates.edit', compact('shippingRate'));
    }

    /**
     * Memperbarui tarif ongkir.
     */
    public function update(UpdateShippingRateRequest $request, ShippingRate $shippingRate): RedirectResponse
    {
        $data = $request->validated();
        $data['is_fallback'] = $request->boolean('is_fallback', false);

        $shippingRate->update($data);

        return redirect()
            ->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil diperbarui.');
    }

    /**
     * Menghapus tarif ongkir.
     */
    public function destroy(ShippingRate $shippingRate): RedirectResponse
    {
        $shippingRate->delete();

        return redirect()
            ->route('admin.shipping-rates.index')
            ->with('success', 'Tarif pengiriman berhasil dihapus.');
    }
}
