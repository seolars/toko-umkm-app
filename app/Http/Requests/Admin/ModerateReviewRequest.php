<?php

/**
 * Tujuan file: Form Request validasi moderasi ulasan produk oleh Admin.
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ModerateReviewRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memoderasi ulasan.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi status visibilitas dan alasan penyembunyian ulasan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'is_hidden' => ['required', 'boolean'],
            'hidden_reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}
