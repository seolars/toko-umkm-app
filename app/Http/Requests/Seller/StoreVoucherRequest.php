<?php

/**
 * Tujuan file: Form Request validasi pembuatan voucher promo toko oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVoucherRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak membuat voucher.
     */
    public function authorize(): bool
    {
        return ($this->user()?->isSeller() ?? false) && $this->user()?->store !== null;
    }

    /**
     * Aturan validasi input pembuatan voucher toko.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $storeId = $this->user()?->store?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('vouchers', 'code')->where('store_id', $storeId),
            ],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed_amount'])],
            'value' => ['required', 'numeric', 'min:1'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
