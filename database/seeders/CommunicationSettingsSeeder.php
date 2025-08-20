<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationChannelSetting;
use App\Enums\AppEvent;

class CommunicationSettingsSeeder extends Seeder
{
    public function run()
    {
        foreach (AppEvent::cases() as  $event) {
            NotificationChannelSetting::updateOrCreate(
                ['event' => $event->value],
                [
                    'sms'       => true,
                    'whatsapp'  => true,
                    'email'     => true
                ]
            );
        }
    }
}
