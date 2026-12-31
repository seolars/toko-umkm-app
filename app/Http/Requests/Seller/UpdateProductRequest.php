<?php

/**
 * Tujuan file: Form Request validasi pembaruan produk oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak memperbarui produk miliknya.
     */
    public function authorize(): bool
    {
        $product = $this->route('product');

        return ($this->user()?->isSeller() ?? false)
            && $this->user()?->store !== null
            && ($product === null || $product->store_id === $this->user()->store->id);
    }

    /**
     * Aturan validasi input pembaruan produk.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $storeId = $this->user()?->store?->id;
        $productId = $this->route('product')?->id ?? $this->route('product');

        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')
                    ->where('store_id', $storeId)
                    ->ignore($productId),
            ],
            'description' => ['required', 'string'],
            'condition' => ['required', Rule::in(['new', 'used'])],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'sell_price' => ['required', 'numeric', 'min:100'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'min_order' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', Rule::enum(ProductStatus::class)],
            'category_ids' => ['sometimes', 'array', 'min:1'],
            'category_ids.*' => ['exists:categories,id'],
            'primary_category_id' => ['nullable', 'exists:categories,id'],
        ];
    }
}
