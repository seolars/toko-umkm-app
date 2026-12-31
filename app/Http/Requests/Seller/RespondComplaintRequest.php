<?php

/**
 * Tujuan file: Form Request validasi tanggapan komplain pembeli oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Enums\ComplaintStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RespondComplaintRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak menanggapi komplain milik tokonya.
     */
    public function authorize(): bool
    {
        $complaint = $this->route('complaint');

        return ($this->user()?->isSeller() ?? false)
            && $this->user()?->store !== null
            && ($complaint === null || $complaint->store_id === $this->user()->store->id);
    }

    /**
     * Aturan validasi tanggapan komplain penjual.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                ComplaintStatus::SellerAgreed->value,
                ComplaintStatus::EscalatedToAdmin->value,
            ])],
            'seller_response' => ['required', 'string', 'max:1000'],
        ];
    }
}
