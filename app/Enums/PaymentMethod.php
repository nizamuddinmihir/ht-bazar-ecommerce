<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BKASH_OFFLINE  = 'bkash-offline';
    case ROCKET_OFFLINE = 'rocket-offline';
    case BKASH_ONLINE   = 'bkash-online';
    case SSLCOMMERZ     = 'sslcommerz';
}
