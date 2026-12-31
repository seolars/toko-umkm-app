<?php

/**
 * Tujuan file: Enum status transaksi pembayaran induk (parent payment).
 */

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case WaitingVerification = 'waiting_verification';
    case Paid = 'paid';
    case Rejected = 'rejected';
    case Expired = 'expired';
    case Failed = 'failed';
}
