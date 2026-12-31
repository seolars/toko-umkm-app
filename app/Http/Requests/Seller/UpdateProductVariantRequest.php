<?php

/**
 * Tujuan file: Form Request validasi pembaruan varian produk oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductVariantRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak memperbarui varian produk miliknya.
     */
    public function authorize(): bool
    {
        $variant = $this->route('product_variant');
        $store = $this->user()?->store;

        return ($this->user()?->isSeller() ?? false)
            && $store !== null
            && ($variant === null || $variant->product?->store_id === $store->id);
    }

    /**
     * Aturan validasi input pembaruan varian produk.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $variant = $this->route('product_variant');
        $variantId = $variant?->id ?? $variant;
        $productId = $variant?->product_id;

        return [
            'name' => ['required', 'string', 'max:150'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variants', 'sku')
                    ->where('product_id', $productId)
                    ->ignore($variantId),
            ],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_threshold' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
