<?php

/**
 * Tujuan file: Form Request validasi pencatatan biaya operasional toko oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak mencatat pengeluaran toko.
     */
    public function authorize(): bool
    {
        return ($this->user()?->isSeller() ?? false) && $this->user()?->store !== null;
    }

    /**
     * Aturan validasi input pengeluaran operasional toko.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'expense_date' => ['required', 'date'],
            'category' => ['required', Rule::in(['packaging', 'ads', 'transport', 'utility', 'other'])],
            'amount' => ['required', 'numeric', 'min:1'],
            'description' => ['required', 'string'],
            'receipt' => ['nullable', 'image', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }
}
