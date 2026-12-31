<?php

/**
 * Tujuan file: Resource Controller manajemen katalog produk milik toko UMKM oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Menampilkan daftar produk milik toko penjual beserta pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $products = $store
            ? $store->products()
                ->with(['categories', 'images'])
                ->filter($request->only(['search', 'category_id', 'min_price', 'max_price']))
                ->latest()
                ->paginate(20)
                ->withQueryString()
            : collect();

        return view('seller.products.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan form tambah produk baru.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('seller.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru beserta relasi kategori dan foto melalui ProductService.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'];
        $primaryCategoryId = $data['primary_category_id'] ?? $categoryIds[0];

        unset($data['category_ids'], $data['primary_category_id'], $data['images']);
        $data['has_variants'] = $request->boolean('has_variants', false);

        $this->productService->create(
            store: $request->user()->store,
            data: $data,
            categoryIds: $categoryIds,
            primaryCategoryId: $primaryCategoryId,
            images: $request->file('images', []),
        );

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail produk milik penjual.
     */
    public function show(Request $request, Product $product): View
    {
        abort_if($product->store_id !== $request->user()->store?->id, 403);
        $product->load(['categories', 'images', 'variants']);

        return view('seller.products.show', compact('product'));
    }

    /**
     * Menampilkan form ubah produk.
     */
    public function edit(Request $request, Product $product): View
    {
        abort_if($product->store_id !== $request->user()->store?->id, 403);
        $product->load('categories');
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui data produk milik penjual melalui ProductService.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $categoryIds = $data['category_ids'] ?? null;
        $primaryCategoryId = $data['primary_category_id'] ?? null;
        unset($data['category_ids'], $data['primary_category_id']);

        $this->productService->update(
            product: $product,
            data: $data,
            categoryIds: $categoryIds,
            primaryCategoryId: $primaryCategoryId,
        );

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk secara lunak (soft delete).
     */
    public function destroy(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->store_id !== $request->user()->store?->id, 403);
        $product->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
