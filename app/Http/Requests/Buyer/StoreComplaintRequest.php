<?php

/**
 * Tujuan file: Form Request validasi pengajuan komplain/retur pesanan oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplaintRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak mengajukan komplain.
     */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * Aturan validasi pengajuan tiket komplain pesanan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'exists:orders,id', 'unique:complaints,order_id'],
            'category' => ['required', Rule::in(['damaged', 'wrong_item', 'incomplete', 'not_as_described'])],
            'description' => ['required', 'string', 'min:10'],
            'desired_solution' => ['required', Rule::in(['refund', 'return_and_refund', 'replacement'])],
            'evidence' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
