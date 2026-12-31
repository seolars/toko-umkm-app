<?php

/**
 * Tujuan file: Enum status pengajuan komplain/retur barang.
 */

namespace App\Enums;

enum ComplaintStatus: string
{
    case Open = 'open';
    case SellerAgreed = 'seller_agreed';
    case EscalatedToAdmin = 'escalated_to_admin';
    case ResolvedRefund = 'resolved_refund';
    case ResolvedSeller = 'resolved_seller';
}
