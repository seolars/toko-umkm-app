<?php

/**
 * Tujuan file: Resource Controller manajemen multi-alamat pengiriman milik Pembeli.
 */

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreAddressRequest;
use App\Http\Requests\Buyer\UpdateAddressRequest;
use App\Models\City;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Menampilkan daftar alamat pengiriman pembeli.
     */
    public function index(Request $request): View
    {
        $addresses = $request->user()->addresses()->with('city')->latest('is_default')->get();

        return view('buyer.addresses.index', compact('addresses'));
    }

    /**
     * Menampilkan form tambah alamat pengiriman baru.
     */
    public function create(): View
    {
        $cities = City::where('is_active', true)->orderBy('name')->get();

        return view('buyer.addresses.create', compact('cities'));
    }

    /**
     * Menyimpan alamat pengiriman baru milik pembeli.
     */
    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $city = City::findOrFail($data['city_id']);
        $data['city_name'] = $city->name;
        $data['is_default'] = $request->boolean('is_default', false);

        if ($data['is_default']) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create($data);

        return redirect()
            ->route('buyer.user-addresses.index')
            ->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    /**
     * Menampilkan form ubah alamat pengiriman.
     */
    public function edit(Request $request, UserAddress $userAddress): View
    {
        abort_if($userAddress->user_id !== $request->user()->id, 403);
        $cities = City::where('is_active', true)->orderBy('name')->get();

        return view('buyer.addresses.edit', compact('userAddress', 'cities'));
    }

    /**
     * Memperbarui alamat pengiriman pembeli.
     */
    public function update(UpdateAddressRequest $request, UserAddress $userAddress): RedirectResponse
    {
        $data = $request->validated();
        $city = City::findOrFail($data['city_id']);
        $data['city_name'] = $city->name;
        $data['is_default'] = $request->boolean('is_default', false);

        if ($data['is_default']) {
            $request->user()->addresses()->where('id', '!=', $userAddress->id)->update(['is_default' => false]);
        }

        $userAddress->update($data);

        return redirect()
            ->route('buyer.user-addresses.index')
            ->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    /**
     * Menghapus alamat pengiriman pembeli.
     */
    public function destroy(Request $request, UserAddress $userAddress): RedirectResponse
    {
        abort_if($userAddress->user_id !== $request->user()->id, 403);
        $userAddress->delete();

        return redirect()
            ->route('buyer.user-addresses.index')
            ->with('success', 'Alamat pengiriman berhasil dihapus.');
    }
}
