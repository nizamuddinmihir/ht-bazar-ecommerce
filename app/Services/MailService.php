<?php

namespace App\Services;

use App\Enums\AppEvent;
use App\Mail\OrderStatusMail;
use Illuminate\Support\Facades\Mail;
use App\Models\NotificationChannelSetting;

class MailService
{


    // Generate bkash token
    public function sendMail($data, ?AppEvent $event = null)
    {
        try {
            // Only send mail if the event's email channel is open
            if ($event && !$event->isChannelOpen(NotificationChannelSetting::MAIL)) {
                return false;
            }

            setEmailConfigurations();

            Mail::to($data['user']->email)->send(new OrderStatusMail($data));
        } catch (\Exception $e) {
            logger()->error('Email sending failed', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
