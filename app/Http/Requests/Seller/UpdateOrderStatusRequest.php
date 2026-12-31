<?php

/**
 * Tujuan file: Form Request validasi pembaruan status pesanan oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak memperbarui pesanan milik tokonya.
     */
    public function authorize(): bool
    {
        $order = $this->route('order');

        return ($this->user()?->isSeller() ?? false)
            && $this->user()?->store !== null
            && ($order === null || $order->store_id === $this->user()->store->id);
    }

    /**
     * Aturan validasi perubahan status pesanan oleh penjual.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                OrderStatus::Processing->value,
                OrderStatus::Shipped->value,
                OrderStatus::Cancelled->value,
            ])],
            'tracking_number' => ['nullable', 'required_if:status,shipped', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
