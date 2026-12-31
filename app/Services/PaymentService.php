<?php

/**
 * Tujuan file: Service Layer untuk verifikasi pembayaran manual dan pembaruan status pesanan terkait.
 */

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Memverifikasi (menyetujui atau menolak) pembayaran secara atomik beserta pembaruan status pesanan.
     *
     * @param array<string, mixed> $data
     */
    public function verify(Payment $payment, User $admin, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $admin, $data): Payment {
            $newStatus = $data['status'];

            $payload = [
                'status' => $newStatus,
                'verified_by' => $admin->id,
                'rejection_reason' => $newStatus === PaymentStatus::Rejected->value
                    ? ($data['rejection_reason'] ?? null)
                    : null,
            ];

            if ($newStatus === PaymentStatus::Paid->value) {
                $payload['paid_at'] = $payment->paid_at ?? now();
                $payload['paid_amount'] = $payment->paid_amount ?? $payment->grand_total;
            }

            $payment->update($payload);

            if ($newStatus === PaymentStatus::Paid->value) {
                foreach ($payment->orders as $order) {
                    if ($order->status === OrderStatus::PendingPayment || $order->status === OrderStatus::WaitingVerification) {
                        $order->update([
                            'status' => OrderStatus::Paid,
                            'paid_at' => now(),
                        ]);
                        $order->statusHistories()->create([
                            'status' => OrderStatus::Paid->value,
                            'note' => 'Pembayaran diverifikasi oleh Admin.',
                            'changed_by' => $admin->id,
                        ]);
                    }
                }
            }

            return $payment->refresh();
        });
    }
}
