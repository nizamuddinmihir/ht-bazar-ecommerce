<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class NotificationComposer
{

    public function __construct()
    {
        //
    }

    /**
     * @param View $view
     */
    public function compose(View $view)
    {
        // $notifications = Auth::user()->notifications()->latest()->take(10)->get();   

        $notifications = Cache::remember("notifications-for-" . auth()->id(), now()->addMinutes(5), fn() => auth()->user()->notifications()->latest()->take(10)->get());

        $view->with('notifications', $notifications);
    }
}
