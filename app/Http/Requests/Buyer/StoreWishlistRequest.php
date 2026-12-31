<?php

/**
 * Tujuan file: Form Request validasi penambahan produk ke wishlist oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class StoreWishlistRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak menambahkan produk ke wishlist.
     */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * Aturan validasi penambahan produk wishlist.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
        ];
    }
}
