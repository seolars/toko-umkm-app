<?php

/**
 * Tujuan file: Form Request validasi penambahan produk baru oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak menambah produk.
     */
    public function authorize(): bool
    {
        return ($this->user()?->isSeller() ?? false) && $this->user()?->store !== null;
    }

    /**
     * Aturan validasi input penambahan produk.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $storeId = $this->user()?->store?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->where('store_id', $storeId),
            ],
            'description' => ['required', 'string'],
            'condition' => ['required', Rule::in(['new', 'used'])],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'sell_price' => ['required', 'numeric', 'min:100'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'min_order' => ['nullable', 'integer', 'min:1'],
            'has_variants' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::enum(ProductStatus::class)],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['exists:categories,id'],
            'primary_category_id' => ['nullable', 'exists:categories,id'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
