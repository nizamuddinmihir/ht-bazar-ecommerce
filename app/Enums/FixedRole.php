<?php

namespace App\Enums;


enum FixedRole: string
{
    case SuperAdmin = 'super-admin';
    case Customer   = 'customer';
    case Reseller   = 'reseller';
}
