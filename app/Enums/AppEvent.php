<?php

namespace App\Enums;

use App\Models\NotificationChannelSetting;

enum AppEvent: string
{
    case USER_SIGNED_UP     = 'user_signed_up';
    case PASSWORD_RESET     = 'password_reset';

    case SEND_TWO_FA_TOKEN  = 'send_two_fa_token';

    case ORDER_PROCESSING   = 'order_processing';
    case ORDER_ON_HOLD      = 'order_on_hold';
    case ORDER_COMPLETED    = 'order_completed';
    case ORDER_REFUNDED     = 'order_refunded';
    case ORDER_CANCELLED    = 'order_cancelled';

    case ADMIN_ORDER_UPDATE = 'admin_order_update';



    public function isChannelOpen(string $channel): bool
    {
        return cache()->rememberForever("notification_channel:{$this->value}:{$channel}", fn() => NotificationChannelSetting::where('event', $this->value)->value($channel) ?? false);
    }
}
