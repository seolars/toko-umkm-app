<?php

/**
 * Tujuan file: Controller manajemen daftar produk favorit (wishlist) Pembeli.
 */

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreWishlistRequest;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Menampilkan daftar produk favorit milik pembeli.
     */
    public function index(Request $request): View
    {
        $wishlists = $request->user()
            ->wishlists()
            ->with(['product.store', 'product.images'])
            ->latest('created_at')
            ->paginate(20);

        return view('buyer.wishlists.index', compact('wishlists'));
    }

    /**
     * Menambahkan produk ke wishlist pembeli (idempoten).
     */
    public function store(StoreWishlistRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
        ]);

        return back()->with('success', 'Produk ditambahkan ke wishlist.');
    }

    /**
     * Menghapus produk dari wishlist pembeli.
     */
    public function destroy(Request $request, Wishlist $wishlist): RedirectResponse
    {
        abort_if($wishlist->user_id !== $request->user()->id, 403);
        $wishlist->delete();

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}
