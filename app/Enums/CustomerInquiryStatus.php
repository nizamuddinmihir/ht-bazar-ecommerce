<?php

namespace App\Enums;

enum CustomerInquiryStatus: string
{
    case New        = 'New';
    case Reviewed   = 'Reviewed';
    case Resolved   = 'Resolved';
}
