<?php

/**
 * Tujuan file: Controller verifikasi dan persetujuan pencairan dana (payout) oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePayoutRequest;
use App\Models\PayoutRequest;
use App\Services\PayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PayoutRequestController extends Controller
{
    public function __construct(
        private readonly PayoutService $payoutService,
    ) {}

    /**
     * Menampilkan daftar pengajuan pencairan dana dari toko UMKM.
     */
    public function index(Request $request): View
    {
        $payoutRequests = PayoutRequest::with(['store', 'processor'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payout-requests.index', compact('payoutRequests'));
    }

    /**
     * Menampilkan detail pengajuan pencairan dana.
     */
    public function show(PayoutRequest $payoutRequest): View
    {
        $payoutRequest->load(['store', 'processor']);

        return view('admin.payout-requests.show', compact('payoutRequest'));
    }

    /**
     * Menyetujui atau menolak pengajuan pencairan dana toko melalui PayoutService.
     */
    public function update(UpdatePayoutRequest $request, PayoutRequest $payoutRequest): RedirectResponse
    {
        try {
            $this->payoutService->process(
                payoutRequest: $payoutRequest,
                admin: $request->user(),
                data: $request->validated(),
                transferProof: $request->file('transfer_proof'),
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.payout-requests.show', $payoutRequest)
            ->with('success', 'Pengajuan pencairan dana berhasil diproses.');
    }
}
