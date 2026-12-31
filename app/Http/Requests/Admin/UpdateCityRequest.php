<?php

/**
 * Tujuan file: Form Request validasi pembaruan kota/kabupaten & zona pengiriman oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCityRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui data kota.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input pembaruan kota.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'province' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            'zone_code' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
