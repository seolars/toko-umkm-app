<?php

/**
 * Tujuan file: Form Request validasi verifikasi pembayaran transaksi oleh Admin.
 */

namespace App\Http\Requests\Admin;

use App\Enums\PaymentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyPaymentRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memverifikasi pembayaran.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi verifikasi pembayaran.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                PaymentStatus::Paid->value,
                PaymentStatus::Rejected->value,
            ])],
            'rejection_reason' => ['nullable', 'required_if:status,rejected', 'string', 'max:1000'],
        ];
    }
}
