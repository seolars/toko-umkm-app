<?php

/**
 * Tujuan file: Form Request validasi pembaruan jumlah item di keranjang oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak mengubah jumlah item keranjang miliknya.
     */
    public function authorize(): bool
    {
        $cartItem = $this->route('cart_item');

        return ($this->user()?->isBuyer() ?? false)
            && ($cartItem === null || $cartItem->user_id === $this->user()->id);
    }

    /**
     * Aturan validasi perubahan kuantitas item keranjang.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'qty' => ['required', 'integer', 'min:1'],
        ];
    }
}
