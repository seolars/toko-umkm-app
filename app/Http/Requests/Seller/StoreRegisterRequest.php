<?php

/**
 * Tujuan file: Form Request validasi pendaftaran/pembaruan profil toko UMKM oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegisterRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak mendaftarkan atau mengubah toko.
     */
    public function authorize(): bool
    {
        return $this->user()?->isSeller() ?? false;
    }

    /**
     * Aturan validasi data profil toko dan rekening bank.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'primary_category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'city_id' => ['required', 'exists:cities,id'],
            'address' => ['required', 'string'],
            'operating_hours' => ['nullable', 'string', 'max:150'],
            'is_open' => ['nullable', 'boolean'],
            'bank_name' => ['required', 'string', 'max:100'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_holder' => ['required', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
