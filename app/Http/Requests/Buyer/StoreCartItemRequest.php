<?php

/**
 * Tujuan file: Form Request validasi penambahan item ke keranjang belanja oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCartItemRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak menambah item ke keranjang.
     */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * Aturan validasi item keranjang belanja.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ];
    }
}
