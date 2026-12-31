<?php

/**
 * Tujuan file: Enum status pengembalian dana (refund) pada pesanan.
 */

namespace App\Enums;

enum OrderRefundStatus: string
{
    case None = 'none';
    case PendingRefund = 'pending_refund';
    case Approved = 'approved';
    case Refunded = 'refunded';
}
