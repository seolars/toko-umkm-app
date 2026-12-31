<?php

/**
 * Tujuan file: Form Request validasi pembaruan alamat pengiriman oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak memperbarui alamat miliknya.
     */
    public function authorize(): bool
    {
        $address = $this->route('user_address') ?? $this->route('address');

        return ($this->user()?->isBuyer() ?? false)
            && ($address === null || $address->user_id === $this->user()->id);
    }

    /**
     * Aturan validasi input pembaruan alamat pengiriman.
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
