<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NotificationChannelSetting;
use App\Enums\AppEvent;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    public function index()
    {
        $settings   = NotificationChannelSetting::all()->keyBy(fn($item) => $item->event->value);

        $events     = AppEvent::cases();

        return view('backend.settings.notification-channels', compact('settings', 'events'));
    }

    public function update(Request $request)
    {
        foreach ($request->input('settings', []) as $event => $channels) {
            NotificationChannelSetting::updateOrCreate(
                ['event' => $event],
                [
                    'sms'       => isset($channels['sms']),
                    'whatsapp'  => isset($channels['whatsapp']),
                    'email'     => isset($channels['email']),
                ]
            );
        }

        return redirect()->back()->with('success', 'Settings updated.');
    }
}
