<?php

/**
 * Tujuan file: Form Request validasi pembaruan pengaturan global platform oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlatformSettingRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak mengubah pengaturan platform.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi input pembaruan pengaturan platform.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'value' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
