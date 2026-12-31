<?php

/**
 * Tujuan file: Form Request validasi pembaruan kurir/ekspedisi oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui kurir.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input pembaruan kurir.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $courierId = $this->route('courier')?->id ?? $this->route('courier');

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('couriers', 'code')->ignore($courierId)],
            'name' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
