<?php

/**
 * Tujuan file: Controller verifikasi dan moderasi toko UMKM oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Enums\StoreStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStoreStatusRequest;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Menampilkan daftar seluruh toko UMKM beserta filter status.
     */
    public function index(Request $request): View
    {
        $stores = Store::with(['owner', 'city', 'primaryCategory'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.stores.index', compact('stores'));
    }

    /**
     * Menampilkan detail profil toko UMKM untuk verifikasi/moderasi.
     */
    public function show(Store $store): View
    {
        $store->load(['owner', 'city', 'primaryCategory'])->loadCount(['products', 'orders']);

        return view('admin.stores.show', compact('store'));
    }

    /**
     * Memperbarui status toko (approve, reject, suspend, atau aktifkan kembali).
     */
    public function update(UpdateStoreStatusRequest $request, Store $store): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['status'] === StoreStatus::Active->value && $store->verified_at === null) {
            $validated['verified_at'] = now();
        }

        $store->update($validated);

        return redirect()
            ->route('admin.stores.show', $store)
            ->with('success', 'Status toko berhasil diperbarui.');
    }
}
