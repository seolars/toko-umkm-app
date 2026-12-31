<?php

/**
 * Tujuan file: Service Layer untuk pengelolaan ulasan pembeli, foto ulasan, dan kalkulasi rating produk.
 */

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReviewService
{
    /**
     * Menyimpan ulasan baru dan memperbarui rata-rata rating produk.
     *
     * @param array<string, mixed> $data
     */
    public function create(User $user, OrderItem $orderItem, array $data, ?UploadedFile $photo = null): ProductReview
    {
        $photoPath = $photo?->store('reviews', 'public');

        $review = ProductReview::create([
            'product_id' => $orderItem->product_id,
            'order_item_id' => $orderItem->id,
            'user_id' => $user->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'photo_path' => $photoPath,
        ]);

        $this->recalculateProductRating($orderItem->product_id);

        return $review;
    }

    /**
     * Memperbarui ulasan yang ada, mengganti foto jika diunggah ulang, dan menghitung ulang rating produk.
     *
     * @param array<string, mixed> $data
     */
    public function update(ProductReview $review, array $data, ?UploadedFile $photo = null): ProductReview
    {
        if ($photo !== null) {
            if ($review->photo_path) {
                Storage::disk('public')->delete($review->photo_path);
            }
            $data['photo_path'] = $photo->store('reviews', 'public');
        }
        unset($data['photo']);

        $review->update($data);
        $this->recalculateProductRating($review->product_id);

        return $review;
    }

    /**
     * Menghapus ulasan beserta fotonya dan menghitung ulang rata-rata rating produk.
     */
    public function delete(ProductReview $review): void
    {
        $productId = $review->product_id;

        if ($review->photo_path) {
            Storage::disk('public')->delete($review->photo_path);
        }

        $review->delete();
        $this->recalculateProductRating($productId);
    }

    /**
     * Menghitung ulang rata-rata rating produk dari seluruh ulasan yang tampil.
     */
    public function recalculateProductRating(int $productId): void
    {
        $avg = ProductReview::where('product_id', $productId)
            ->where('is_hidden', false)
            ->avg('rating');

        Product::where('id', $productId)->update([
            'rating_avg' => round((float) ($avg ?? 0), 2),
        ]);
    }
}
