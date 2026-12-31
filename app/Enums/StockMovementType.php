<?php

/**
 * Tujuan file: Enum jenis mutasi stok pada tabel stock_movements.
 */

namespace App\Enums;

enum StockMovementType: string
{
    case Initial = 'initial';
    case Restock = 'restock';
    case Opname = 'opname';
    case SaleReserve = 'sale_reserve';
    case CancelRestock = 'cancel_restock';
    case ExpiredRestock = 'expired_restock';
    case SellerRejectRestock = 'seller_reject_restock';
}
