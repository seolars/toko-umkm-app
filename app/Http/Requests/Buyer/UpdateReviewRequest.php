<?php

/**
 * Tujuan file: Form Request validasi pembaruan ulasan & rating produk oleh Pembeli.
 */

namespace App\Http\Requests\Buyer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReviewRequest extends FormRequest
{
    /**
     * Menentukan apakah pembeli berhak memperbarui ulasan miliknya.
     */
    public function authorize(): bool
    {
        $review = $this->route('review');

        return ($this->user()?->isBuyer() ?? false)
            && ($review === null || $review->user_id === $this->user()->id);
    }

    /**
     * Aturan validasi pembaruan ulasan produk.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
