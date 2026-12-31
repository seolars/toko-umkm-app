<?php

/**
 * Tujuan file: Form Request validasi penambahan kota/kabupaten & zona pengiriman oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCityRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak menambah data kota.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input penambahan kota.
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
