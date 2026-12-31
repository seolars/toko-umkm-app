<?php

/**
 * Tujuan file: Resource Controller CRUD ulasan dan rating produk terverifikasi oleh Pembeli.
 */

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buyer\StoreReviewRequest;
use App\Http\Requests\Buyer\UpdateReviewRequest;
use App\Models\OrderItem;
use App\Models\ProductReview;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
    ) {}

    /**
     * Menampilkan daftar ulasan yang telah ditulis pembeli.
     */
    public function index(Request $request): View
    {
        $reviews = ProductReview::with(['product', 'orderItem.order'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('buyer.reviews.index', compact('reviews'));
    }

    /**
     * Menampilkan form tulis ulasan baru untuk item pesanan berstatus delivered/completed.
     */
    public function create(Request $request): View
    {
        $reviewableItems = OrderItem::with(['order.store', 'product'])
            ->whereHas('order', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id)
                    ->whereIn('status', ['delivered', 'completed']);
            })
            ->whereDoesntHave('review')
            ->latest()
            ->get();

        $selectedOrderItemId = $request->integer('order_item_id') ?: null;

        return view('buyer.reviews.create', compact('reviewableItems', 'selectedOrderItemId'));
    }

    /**
     * Menyimpan ulasan dan rating baru melalui ReviewService.
     */
    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $orderItem = OrderItem::with('order')->findOrFail($data['order_item_id']);
        abort_if($orderItem->order->user_id !== $request->user()->id, 403);

        $review = $this->reviewService->create(
            user: $request->user(),
            orderItem: $orderItem,
            data: $data,
            photo: $request->file('photo'),
        );

        return redirect()
            ->route('buyer.reviews.show', $review)
            ->with('success', 'Terima kasih, ulasan produk berhasil dikirim.');
    }

    /**
     * Menampilkan detail satu ulasan milik pembeli.
     */
    public function show(Request $request, ProductReview $review): View
    {
        abort_if($review->user_id !== $request->user()->id, 403);
        $review->load(['product.store', 'orderItem.order']);

        return view('buyer.reviews.show', compact('review'));
    }

    /**
     * Menampilkan form ubah ulasan milik pembeli.
     */
    public function edit(Request $request, ProductReview $review): View
    {
        abort_if($review->user_id !== $request->user()->id, 403);
        $review->load(['product', 'orderItem.order']);

        return view('buyer.reviews.edit', compact('review'));
    }

    /**
     * Memperbarui rating, komentar, dan foto ulasan melalui ReviewService.
     */
    public function update(UpdateReviewRequest $request, ProductReview $review): RedirectResponse
    {
        $this->reviewService->update(
            review: $review,
            data: $request->validated(),
            photo: $request->file('photo'),
        );

        return redirect()
            ->route('buyer.reviews.show', $review)
            ->with('success', 'Ulasan produk berhasil diperbarui.');
    }

    /**
     * Menghapus ulasan milik pembeli beserta file fotonya melalui ReviewService.
     */
    public function destroy(Request $request, ProductReview $review): RedirectResponse
    {
        abort_if($review->user_id !== $request->user()->id, 403);

        $this->reviewService->delete($review);

        return redirect()
            ->route('buyer.reviews.index')
            ->with('success', 'Ulasan produk berhasil dihapus.');
    }
}
