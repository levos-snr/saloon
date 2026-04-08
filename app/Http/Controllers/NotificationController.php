<?php

namespace App\Http\Controllers;

use App\Models\InAppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = InAppNotification::where('Reg_id', session('user_id'))
            ->orderByDesc('Created_at')
            ->paginate(20);

        return view('shared.notifications.index', compact('notifications'));
    }

    public function markRead($id)
    {
        $notification = InAppNotification::where('Reg_id', session('user_id'))
            ->where('Not_id', $id)
            ->firstOrFail();

        if (!$notification->Is_read) {
            $notification->update([
                'Is_read' => 1,
                'Read_at' => now(),
            ]);
        }

        return redirect()->back();
    }

    public function markAllRead()
    {
        InAppNotification::where('Reg_id', session('user_id'))
            ->where('Is_read', 0)
            ->update(['Is_read' => 1, 'Read_at' => now()]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
}
