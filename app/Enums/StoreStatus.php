<?php

/**
 * Tujuan file: Enum status verifikasi dan operasional toko UMKM.
 */

namespace App\Enums;

enum StoreStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Rejected = 'rejected';
    case Suspended = 'suspended';
}
