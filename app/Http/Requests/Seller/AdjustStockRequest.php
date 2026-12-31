<?php

/**
 * Tujuan file: Form Request validasi penyesuaian stok manual oleh Penjual.
 */

namespace App\Http\Requests\Seller;

use App\Enums\StockMovementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdjustStockRequest extends FormRequest
{
    /**
     * Menentukan apakah penjual berhak menyesuaikan stok produk.
     */
    public function authorize(): bool
    {
        return ($this->user()?->isSeller() ?? false) && $this->user()?->store !== null;
    }

    /**
     * Aturan validasi mutasi stok manual.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'type' => ['required', Rule::enum(StockMovementType::class)],
            'qty_change' => ['required', 'integer', 'not_in:0'],
            'notes' => ['required', 'string', 'max:500'],
        ];
    }
}
