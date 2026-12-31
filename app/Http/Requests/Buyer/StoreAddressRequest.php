<?php

/**
 * Tujuan file: Form Request validasi penambahan alamat pengiriman oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak menambah alamat.
     */
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * Aturan validasi input alamat pengiriman baru.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'province' => ['required', 'string', 'max:100'],
            'city_id' => ['required', 'exists:cities,id'],
            'district' => ['required', 'string', 'max:150'],
            'address_line' => ['required', 'string'],
            'postal_code' => ['required', 'string', 'max:15'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
