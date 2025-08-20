<?php

namespace App\Enums;

enum Visiblity: string
{
    case OpenForAll              = 'open-for-all';
    case LoggedinCustomersOnly   = 'loggedin-customer-only';
}
