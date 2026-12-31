<?php

/**
 * Tujuan file: Form Request validasi pembaruan tarif ongkos kirim oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShippingRateRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui tarif pengiriman.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input pembaruan tarif ongkir.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'rate_per_kg' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'string', 'max:50'],
            'is_fallback' => ['nullable', 'boolean'],
        ];
    }
}
