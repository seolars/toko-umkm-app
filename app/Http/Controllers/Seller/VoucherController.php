<?php

/**
 * Tujuan file: Resource Controller manajemen voucher promo toko oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreVoucherRequest;
use App\Http\Requests\Seller\UpdateVoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    /**
     * Menampilkan daftar voucher promo milik toko.
     */
    public function index(Request $request): View
    {
        $vouchers = $request->user()->store
            ? $request->user()->store->vouchers()->latest()->paginate(20)
            : collect();

        return view('seller.vouchers.index', compact('vouchers'));
    }

    /**
     * Menampilkan form tambah voucher baru.
     */
    public function create(): View
    {
        return view('seller.vouchers.create');
    }

    /**
     * Menyimpan voucher baru ke basis data.
     */
    public function store(StoreVoucherRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['store_id'] = $request->user()->store->id;
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active', true);

        Voucher::create($data);

        return redirect()
            ->route('seller.vouchers.index')
            ->with('success', 'Voucher berhasil dibuat.');
    }

    /**
     * Menampilkan detail voucher.
     */
    public function show(Request $request, Voucher $voucher): View
    {
        abort_if($voucher->store_id !== $request->user()->store?->id, 403);
        $voucher->loadCount('usages');

        return view('seller.vouchers.show', compact('voucher'));
    }

    /**
     * Menampilkan form ubah voucher.
     */
    public function edit(Request $request, Voucher $voucher): View
    {
        abort_if($voucher->store_id !== $request->user()->store?->id, 403);

        return view('seller.vouchers.edit', compact('voucher'));
    }

    /**
     * Memperbarui data voucher toko.
     */
    public function update(UpdateVoucherRequest $request, Voucher $voucher): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active', true);

        $voucher->update($data);

        return redirect()
            ->route('seller.vouchers.index')
            ->with('success', 'Voucher berhasil diperbarui.');
    }

    /**
     * Menghapus voucher secara lunak (soft delete).
     */
    public function destroy(Request $request, Voucher $voucher): RedirectResponse
    {
        abort_if($voucher->store_id !== $request->user()->store?->id, 403);
        $voucher->delete();

        return redirect()
            ->route('seller.vouchers.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }
}
