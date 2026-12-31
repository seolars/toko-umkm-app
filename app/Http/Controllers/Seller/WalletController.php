<?php

/**
 * Tujuan file: Controller saldo wallet dan pengajuan pencairan dana (payout) oleh Penjual.
 */

namespace App\Http\Controllers\Seller;

use App\Enums\PayoutStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StorePayoutRequest;
use App\Models\PayoutRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    /**
     * Menampilkan ringkasan saldo wallet, riwayat mutasi, dan daftar pengajuan payout.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $transactions = $store
            ? $store->walletTransactions()->latest('created_at')->paginate(20)
            : collect();
        $payouts = $store
            ? $store->payoutRequests()->latest()->take(10)->get()
            : collect();

        return view('seller.wallet.index', compact('store', 'transactions', 'payouts'));
    }

    /**
     * Menyimpan pengajuan pencairan dana (payout) baru dari saldo toko.
     */
    public function store(StorePayoutRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $data = $request->validated();

        PayoutRequest::create([
            'store_id' => $store->id,
            'amount' => $data['amount'],
            'bank_snapshot' => [
                'bank_name' => $store->bank_name,
                'bank_account_number' => $store->bank_account_number,
                'bank_account_holder' => $store->bank_account_holder,
            ],
            'status' => PayoutStatus::Pending,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('seller.wallet.index')
            ->with('success', 'Pengajuan pencairan dana berhasil dikirim.');
    }
}
