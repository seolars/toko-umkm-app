<?php

/**
 * Tujuan file: Controller pemantauan dan konfirmasi pesanan milik Pembeli.
 */

namespace App\Http\Controllers\Buyer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar riwayat pesanan milik pembeli.
     */
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['store', 'items', 'payment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('buyer.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail satu pesanan milik pembeli.
     */
    public function show(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        $order->load(['store', 'items.product', 'statusHistories', 'payment', 'complaint']);

        return view('buyer.orders.show', compact('order'));
    }

    /**
     * Mengonfirmasi pesanan telah diterima pembeli (status selesai).
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        abort_if($order->status !== OrderStatus::Shipped && $order->status !== OrderStatus::Delivered, 422, 'Pesanan belum dapat diselesaikan.');

        $order->update([
            'status' => OrderStatus::Completed,
            'completed_at' => now(),
        ]);

        $order->statusHistories()->create([
            'status' => OrderStatus::Completed,
            'note' => 'Pesanan dikonfirmasi diterima oleh pembeli.',
            'changed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('buyer.orders.show', $order)
            ->with('success', 'Pesanan berhasil diselesaikan. Terima kasih telah berbelanja!');
    }
}
