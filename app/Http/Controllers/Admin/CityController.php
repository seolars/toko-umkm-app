<?php

/**
 * Tujuan file: Resource Controller manajemen master kota/kabupaten dan zona pengiriman oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCityRequest;
use App\Http\Requests\Admin\UpdateCityRequest;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CityController extends Controller
{
    /**
     * Menampilkan daftar kota/kabupaten beserta filter zona atau pencarian nama.
     */
    public function index(Request $request): View
    {
        $cities = City::when($request->filled('search'), function ($q) use ($request) {
            $term = $request->string('search');
            $q->where('name', 'like', "%{$term}%")->orWhere('province', 'like', "%{$term}%");
        })
            ->orderBy('province')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cities.index', compact('cities'));
    }

    /**
     * Menampilkan form tambah kota baru.
     */
    public function create(): View
    {
        return view('admin.cities.create');
    }

    /**
     * Menyimpan data kota baru ke basis data.
     */
    public function store(StoreCityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['zone_code'] = strtoupper($data['zone_code']);
        $data['is_active'] = $request->boolean('is_active', true);

        City::create($data);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'Kota berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kota beserta jumlah toko dan alamat terkait.
     */
    public function show(City $city): View
    {
        $city->loadCount(['stores', 'addresses']);

        return view('admin.cities.show', compact('city'));
    }

    /**
     * Menampilkan form ubah data kota.
     */
    public function edit(City $city): View
    {
        return view('admin.cities.edit', compact('city'));
    }

    /**
     * Memperbarui data kota di basis data.
     */
    public function update(UpdateCityRequest $request, City $city): RedirectResponse
    {
        $data = $request->validated();
        $data['zone_code'] = strtoupper($data['zone_code']);
        $data['is_active'] = $request->boolean('is_active', true);

        $city->update($data);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'Kota berhasil diperbarui.');
    }

    /**
     * Menghapus data kota dari basis data.
     */
    public function destroy(City $city): RedirectResponse
    {
        $city->delete();

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'Kota berhasil dihapus.');
    }
}
