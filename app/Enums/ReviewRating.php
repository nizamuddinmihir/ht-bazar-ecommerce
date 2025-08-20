<?php

namespace App\Enums;

enum ReviewRating: string
{
    case ONE_STAR    = '1.0';
    case ONE_HALF    = '1.5';
    case TWO_STAR    = '2.0';
    case TWO_HALF    = '2.5';
    case THREE_STAR  = '3.0';
    case THREE_HALF  = '3.5';
    case FOUR_STAR   = '4.0';
    case FOUR_HALF   = '4.5';
    case FIVE_STAR   = '5.0';

    public function label(): string
    {
        return match($this) {
            self::ONE_STAR    => '⭐️',
            self::ONE_HALF    => '⭐️✩',
            self::TWO_STAR    => '⭐️⭐️',
            self::TWO_HALF    => '⭐️⭐️✩',
            self::THREE_STAR  => '⭐️⭐️⭐️',
            self::THREE_HALF  => '⭐️⭐️⭐️✩',
            self::FOUR_STAR   => '⭐️⭐️⭐️⭐️',
            self::FOUR_HALF   => '⭐️⭐️⭐️⭐️✩',
            self::FIVE_STAR   => '⭐️⭐️⭐️⭐️⭐️',
        };
    }

}
