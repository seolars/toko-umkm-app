<?php

/**
 * Tujuan file: Controller pemantauan dan verifikasi pembayaran transaksi oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyPaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Menampilkan daftar transaksi pembayaran beserta filter status.
     */
    public function index(Request $request): View
    {
        $payments = Payment::with(['user', 'verifier'])
            ->withCount('orders')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Menampilkan detail pembayaran beserta bukti transfer dan daftar split-order.
     */
    public function show(Payment $payment): View
    {
        $payment->load(['user', 'verifier', 'orders.store']);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Memverifikasi (menyetujui/menolak) pembayaran melalui PaymentService.
     */
    public function update(VerifyPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->paymentService->verify(
            payment: $payment,
            admin: $request->user(),
            data: $request->validated(),
        );

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
