<?php

/**
 * Tujuan file: Form Request validasi penambahan varian produk oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductVariantRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak menambah varian untuk produk miliknya.
     */
    public function authorize(): bool
    {
        $store = $this->user()?->store;
        if (! ($this->user()?->isSeller() ?? false) || $store === null) {
            return false;
        }

        if ($this->filled('product_id')) {
            return Product::where('id', $this->input('product_id'))
                ->where('store_id', $store->id)
                ->exists();
        }

        return true;
    }

    /**
     * Aturan validasi input penambahan varian produk.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variants', 'sku')->where('product_id', $this->input('product_id')),
            ],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_threshold' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
