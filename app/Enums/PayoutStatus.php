<?php

/**
 * Tujuan file: Enum status pengajuan pencairan dana (payout) toko UMKM.
 */

namespace App\Enums;

enum PayoutStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
