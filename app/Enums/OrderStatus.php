<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending    = 'pending';
    case Hold       = 'on-hold';
    case Processing = 'processing';
    case Cancelled  = 'cancelled';
    case Refunded   = 'refunded';
    case Delivered  = 'delivered';
}
