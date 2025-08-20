<?php

namespace App\Enums;

enum ProductType: string
{
    case OneToOne               = 'one-to-one';
    case SharedAccount          = 'shared-account';
    case FamilyBasedProduct     = 'family-based-product';
}