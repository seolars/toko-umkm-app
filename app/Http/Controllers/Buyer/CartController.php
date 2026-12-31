<?php

/**
 * Tujuan file: Resource Controller keranjang belanja Pembeli yang dikelompokkan per toko.
 */

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreCartItemRequest;
use App\Http\Requests\Buyer\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja pembeli dikelompokkan per toko.
     */
    public function index(Request $request): View
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with(['store', 'product.images', 'variant'])
            ->get()
            ->groupBy('store_id');

        return view('buyer.cart.index', compact('cartItems'));
    }

    /**
     * Menambahkan produk/varian ke dalam keranjang belanja pembeli.
     */
    public function store(StoreCartItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $product = Product::findOrFail($data['product_id']);

        $existing = CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->where('variant_id', $data['variant_id'] ?? null)
            ->first();

        if ($existing) {
            $existing->increment('qty', (int) $data['qty']);
        } else {
            CartItem::create([
                'user_id' => $request->user()->id,
                'store_id' => $product->store_id,
                'product_id' => $product->id,
                'variant_id' => $data['variant_id'] ?? null,
                'qty' => $data['qty'],
            ]);
        }

        return redirect()
            ->route('buyer.cart-items.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Memperbarui jumlah item di keranjang belanja pembeli.
     */
    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $cartItem->update($request->validated());

        return redirect()
            ->route('buyer.cart-items.index')
            ->with('success', 'Jumlah item keranjang diperbarui.');
    }

    /**
     * Menghapus item dari keranjang belanja pembeli.
     */
    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_if($cartItem->user_id !== $request->user()->id, 403);
        $cartItem->delete();

        return redirect()
            ->route('buyer.cart-items.index')
            ->with('success', 'Item dihapus dari keranjang.');
    }
}
