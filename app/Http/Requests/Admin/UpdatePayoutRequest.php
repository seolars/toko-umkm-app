<?php

/**
 * Tujuan file: Form Request validasi persetujuan atau penolakan payout oleh Admin.
 */

namespace App\Http\Requests\Admin;

use App\Enums\PayoutStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePayoutRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memproses pencairan dana.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi pemrosesan pencairan dana (mendukung bukti gambar maupun PDF).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                PayoutStatus::Approved->value,
                PayoutStatus::Rejected->value,
            ])],
            'rejection_reason' => ['nullable', 'required_if:status,rejected', 'string', 'max:1000'],
            'transfer_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }
}
