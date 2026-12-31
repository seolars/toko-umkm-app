<?php

/**
 * Tujuan file: Form Request validasi pembaruan biaya operasional toko oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak memperbarui pengeluaran miliknya.
     */
    public function authorize(): bool
    {
        $expense = $this->route('expense');

        return ($this->user()?->isSeller() ?? false)
            && $this->user()?->store !== null
            && ($expense === null || $expense->store_id === $this->user()->store->id);
    }

    /**
     * Aturan validasi input pembaruan pengeluaran toko.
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
