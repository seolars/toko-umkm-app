<?php

/**
 * Tujuan file: Form Request validasi pengiriman ulasan & rating produk oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak menulis ulasan produk.
     */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * Aturan validasi ulasan terverifikasi.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'order_item_id' => ['required', 'exists:order_items,id', 'unique:product_reviews,order_item_id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
