<?php

/**
 * Tujuan file: Form Request validasi pengajuan pencairan dana (payout) oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;

class StorePayoutRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak mengajukan pencairan dana.
     */
    public function authorize(): bool
    {
        return ($this->user()?->isSeller() ?? false) && $this->user()?->store !== null;
    }

    /**
     * Aturan validasi jumlah pencairan dana wallet toko.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxBalance = (float) ($this->user()?->store?->wallet_balance ?? 0);

        return [
            'amount' => ['required', 'numeric', 'min:10000', 'max:' . max($maxBalance, 0)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
