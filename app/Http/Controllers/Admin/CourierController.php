<?php

/**
 * Tujuan file: Resource Controller manajemen master kurir/ekspedisi oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourierRequest;
use App\Http\Requests\Admin\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourierController extends Controller
{
    /**
     * Menampilkan daftar kurir/ekspedisi yang terdaftar.
     */
    public function index(): View
    {
        $couriers = Courier::orderBy('name')->paginate(15);

        return view('admin.couriers.index', compact('couriers'));
    }

    /**
     * Menampilkan form tambah kurir baru.
     */
    public function create(): View
    {
        return view('admin.couriers.create');
    }

    /**
     * Menyimpan data kurir baru ke basis data.
     */
    public function store(StoreCourierRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Courier::create($data);

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu kurir beserta jumlah tarifnya.
     */
    public function show(Courier $courier): View
    {
        $courier->loadCount('shippingRates');

        return view('admin.couriers.show', compact('courier'));
    }

    /**
     * Menampilkan form ubah kurir.
     */
    public function edit(Courier $courier): View
    {
        return view('admin.couriers.edit', compact('courier'));
    }

    /**
     * Memperbarui data kurir di basis data.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $courier->update($data);

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil diperbarui.');
    }

    /**
     * Menghapus data kurir dari basis data.
     */
    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Kurir berhasil dihapus.');
    }
}
