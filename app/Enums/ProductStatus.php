<?php

/**
 * Tujuan file: Enum status penayangan produk UMKM.
 */

namespace App\Enums;

enum ProductStatus: string
{
    case Active = 'active';
    case Draft = 'draft';
    case TakenDown = 'taken_down';
}
