<?php

/**
 * Tujuan file: Service Layer untuk transisi status pesanan dan pencatatan riwayat status kronologis.
 */

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    /**
     * Memperbarui status pesanan beserta metadata pengiriman/pembatalan dan timeline riwayat.
     *
     * @param array<string, mixed> $data
     */
    public function updateStatusBySeller(Order $order, User $actor, array $data): Order
    {
        return DB::transaction(function () use ($order, $actor, $data): Order {
            $payload = ['status' => $data['status']];

            if (! empty($data['tracking_number'])) {
                $payload['tracking_number'] = $data['tracking_number'];
            }
            if ($data['status'] === OrderStatus::Shipped->value) {
                $payload['shipped_at'] = now();
            }
            if ($data['status'] === OrderStatus::Cancelled->value) {
                $payload['cancel_reason'] = $data['note'] ?? 'Dibatalkan oleh penjual';
            }

            $order->update($payload);
            $order->statusHistories()->create([
                'status' => $data['status'],
                'note' => $data['note'] ?? null,
                'changed_by' => $actor->id,
            ]);

            return $order->refresh();
        });
    }
}
