<?php

/**
 * Tujuan file: Enum peran pengguna pada platform TokoKita.
 */

namespace App\Enums;

enum UserRole: string
{
    case Buyer = 'buyer';
    case Seller = 'seller';
    case Admin = 'admin';
}
