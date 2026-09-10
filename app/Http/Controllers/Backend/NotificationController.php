<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use Illuminate\Http\Request;

class NotificationController
{
    public function index(Request $request)
    {
        $notifications = activity_log::with('user')
            ->latest()
            ->paginate(15);

        return view('backend.notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = activity_log::findOrFail($id);
        $notification->is_read = true;
        $notification->save();

        return back();
    }

    public function markAllRead(Request $request)
    {
        activity_log::where('is_read', false)->update(['is_read' => true]);

        return back();
    }
}
