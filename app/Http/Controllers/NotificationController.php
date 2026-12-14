<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    /** Clicking a notification: mark it read and jump to what it is about. */
    public function open(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $requestId = $notification->data['request_id'] ?? null;

        // The request may have been deleted since the notification was sent.
        if ($requestId && !\App\Models\BloodRequest::whereKey($requestId)->exists()) {
            return redirect()->route('notifications.index')
                ->with('error', 'That request is no longer available.');
        }

        // Build the link on the CURRENT host. Stored urls were absolute at the
        // time they were created, so a copy of the app on another port/PC would
        // otherwise jump to the wrong origin (and land on the login page).
        $target = null;

        if ($requestId) {
            $target = route('requests.show', $requestId);
        } elseif (!empty($notification->data['url'])) {
            $path  = parse_url($notification->data['url'], PHP_URL_PATH);
            $query = parse_url($notification->data['url'], PHP_URL_QUERY);
            $target = $path ? $path . ($query ? '?' . $query : '') : null;
        }

        return $target
            ? redirect()->to($target)
            : redirect()->route('notifications.index');
    }
    public function markRead(string $id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        if (isset($notification->data['request_id'])) {
            return redirect()->route('requests.show', $notification->data['request_id']);
        }
        return back();
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }
}