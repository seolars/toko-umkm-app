<?php

/**
 * Tujuan file: Resource Controller manajemen varian produk 1 tingkat milik toko UMKM oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductVariantRequest;
use App\Http\Requests\Seller\UpdateProductVariantRequest;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    /**
     * Menampilkan daftar varian produk milik toko penjual.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $variants = $store
            ? ProductVariant::with('product')
                ->whereHas('product', fn ($q) => $q->where('store_id', $store->id))
                ->when($request->filled('product_id'), fn ($q) => $q->where('product_id', $request->integer('product_id')))
                ->latest()
                ->paginate(20)
                ->withQueryString()
            : collect();

        return view('seller.product-variants.index', compact('variants'));
    }

    /**
     * Menampilkan form tambah varian produk baru.
     */
    public function create(Request $request): View
    {
        $products = $request->user()->store
            ? $request->user()->store->products()->orderBy('name')->get()
            : collect();

        return view('seller.product-variants.create', compact('products'));
    }

    /**
     * Menyimpan varian produk baru ke basis data.
     */
    public function store(StoreProductVariantRequest $request): RedirectResponse
    {
        $variant = ProductVariant::create($request->validated());
        $variant->product?->update(['has_variants' => true]);

        return redirect()
            ->route('seller.product-variants.index')
            ->with('success', 'Varian produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu varian produk.
     */
    public function show(Request $request, ProductVariant $productVariant): View
    {
        abort_if($productVariant->product?->store_id !== $request->user()->store?->id, 403);
        $productVariant->load('product');

        return view('seller.product-variants.show', compact('productVariant'));
    }

    /**
     * Menampilkan form ubah varian produk.
     */
    public function edit(Request $request, ProductVariant $productVariant): View
    {
        abort_if($productVariant->product?->store_id !== $request->user()->store?->id, 403);
        $productVariant->load('product');

        return view('seller.product-variants.edit', compact('productVariant'));
    }

    /**
     * Memperbarui data varian produk.
     */
    public function update(UpdateProductVariantRequest $request, ProductVariant $productVariant): RedirectResponse
    {
        $productVariant->update($request->validated());

        return redirect()
            ->route('seller.product-variants.index')
            ->with('success', 'Varian produk berhasil diperbarui.');
    }

    /**
     * Menghapus varian produk dari basis data.
     */
    public function destroy(Request $request, ProductVariant $productVariant): RedirectResponse
    {
        abort_if($productVariant->product?->store_id !== $request->user()->store?->id, 403);
        $productVariant->delete();

        return redirect()
            ->route('seller.product-variants.index')
            ->with('success', 'Varian produk berhasil dihapus.');
    }
}
