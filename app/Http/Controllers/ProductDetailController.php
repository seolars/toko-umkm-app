<?php

/**
 * Tujuan file: Controller publik untuk menampilkan halaman detail produk beserta ulasan pembeli.
 */

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    /**
     * Menampilkan halaman detail produk lengkap dengan rating dan daftar ulasan terverifikasi.
     */
    public function show(Product $product): View
    {
        $product->load([
            'store',
            'categories',
            'images',
            'variants',
            'reviews' => fn ($query) => $query->visible()->with('user')->latest(),
        ]);

        return view('products.show', compact('product'));
    }
}
