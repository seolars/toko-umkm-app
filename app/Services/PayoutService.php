<?php

/**
 * Tujuan file: Service Layer untuk pemrosesan persetujuan/penolakan pencairan dana (payout)
 * secara atomik beserta pemotongan saldo wallet toko dan pencatatan wallet_transactions.
 */

namespace App\Services;

use App\Enums\PayoutStatus;
use App\Models\PayoutRequest;
use App\Models\Store;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PayoutService
{
    /**
     * Memproses pengajuan pencairan dana oleh Admin secara atomik.
     *
     * @param array<string, mixed> $data
     */
    public function process(
        PayoutRequest $payoutRequest,
        User $admin,
        array $data,
        ?UploadedFile $transferProof = null,
    ): PayoutRequest {
        return DB::transaction(function () use ($payoutRequest, $admin, $data, $transferProof): PayoutRequest {
            $lockedPayout = PayoutRequest::where('id', $payoutRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $data['status'];
            $previousStatus = $lockedPayout->status instanceof \BackedEnum
                ? $lockedPayout->status->value
                : (string) $lockedPayout->status;

            $payload = [
                'status' => $newStatus,
                'rejection_reason' => $newStatus === PayoutStatus::Rejected->value
                    ? ($data['rejection_reason'] ?? null)
                    : null,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ];

            if ($transferProof !== null) {
                $payload['transfer_proof_path'] = $transferProof->store('payouts', 'public');
            }

            // Potong saldo wallet toko hanya sekali ketika status berubah menjadi approved
            if ($newStatus === PayoutStatus::Approved->value && $previousStatus !== PayoutStatus::Approved->value) {
                $store = Store::where('id', $lockedPayout->store_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $amount = (float) $lockedPayout->amount;
                $currentBalance = (float) $store->wallet_balance;

                if ($currentBalance < $amount) {
                    throw new RuntimeException('Saldo wallet toko tidak mencukupi untuk menyetujui pencairan dana ini.');
                }

                $newBalance = round($currentBalance - $amount, 2);
                $store->update(['wallet_balance' => $newBalance]);

                WalletTransaction::create([
                    'store_id' => $store->id,
                    'type' => 'payout_approved',
                    'amount' => -$amount,
                    'balance_after' => $newBalance,
                    'reference_type' => PayoutRequest::class,
                    'reference_id' => $lockedPayout->id,
                    'description' => 'Pencairan dana payout #' . $lockedPayout->id . ' disetujui Admin.',
                ]);
            }

            $lockedPayout->update($payload);

            return $lockedPayout->refresh();
        });
    }
}
