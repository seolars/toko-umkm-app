<?php

/**
 * Tujuan file: Controller pemrosesan pesanan masuk toko oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $orderStatusService,
    ) {}

    /**
     * Menampilkan daftar pesanan yang masuk ke toko penjual.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $orders = $store
            ? $store->orders()
                ->with(['buyer', 'items'])
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
                ->latest()
                ->paginate(20)
                ->withQueryString()
            : collect();

        return view('seller.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan masuk beserta item dan riwayat statusnya.
     */
    public function show(Request $request, Order $order): View
    {
        abort_if($order->store_id !== $request->user()->store?->id, 403);
        $order->load(['buyer', 'items', 'statusHistories', 'payment']);

        return view('seller.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan (proses/kirim/batal beserta nomor resi) melalui OrderStatusService.
     */
    public function update(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $this->orderStatusService->updateStatusBySeller(
            order: $order,
            actor: $request->user(),
            data: $request->validated(),
        );

        return redirect()
            ->route('seller.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
