<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
    
        return response()->json(['success' => true]);
    }

    public function getNotifications(Request $request)
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->skip($request->get('offset', 0)) // Skip the already loaded notifications
            ->take(10)                         // Get the next 10 notifications
            ->get();

        return view('backend.partials.notification', compact('notifications'))->render();
    }
}
