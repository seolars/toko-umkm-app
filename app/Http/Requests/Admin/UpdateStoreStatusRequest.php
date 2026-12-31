<?php

/**
 * Tujuan file: Form Request validasi moderasi status toko UMKM oleh Admin.
 */

namespace App\Http\Requests\Admin;

use App\Enums\StoreStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStoreStatusRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memoderasi status toko.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi perubahan status toko UMKM.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(StoreStatus::class)],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
            'suspension_reason' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
