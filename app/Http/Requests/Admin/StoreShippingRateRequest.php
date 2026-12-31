<?php

/**
 * Tujuan file: Form Request validasi penambahan tarif ongkos kirim oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreShippingRateRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak menambah tarif pengiriman.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input penambahan tarif ongkir.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'courier_id' => ['required', 'exists:couriers,id'],
            'origin_zone' => ['required', 'exists:cities,id'],
            'destination_zone' => ['required', 'exists:cities,id'],
            'rate_per_kg' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'string', 'max:50'],
            'is_fallback' => ['nullable', 'boolean'],
        ];
    }
}
