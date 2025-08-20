<?php

namespace App\Models;

use App\Enums\AppEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NotificationChannelSetting extends Model
{
    use HasFactory;

    public const SMS    = 'sms';
    public const WP     = 'whatsapp';
    public const MAIL   = 'email';

    protected $fillable = ['event', 'sms', 'whatsapp', 'email'];

    protected $casts = [
        'event'     => AppEvent::class,
        'sms'       => 'boolean',
        'whatsapp'  => 'boolean',
        'email'     => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function ($setting) {
            $channels = [self::SMS, self::WP, self::MAIL];

            foreach ($channels as $channel) {
                cache()->forget("notification_channel:{$setting->event->value}:{$channel}");
            }
        });
    }
}
