<?php

/**
 * DRAFT — Person 2 preparation (Week 2). Not wired to routes.
 * Assumed model: Notification (user_id, training_id, message, link, is_read).
 * The topbar bell gets its data from the view composer sketched at the bottom —
 * Person 1: register it in a ServiceProvider.
 */

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** Full history page, newest first. */
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->paginate(30);

        return view('notifications.index', compact('notifications'));
    }

    /** Mark one as read, then follow its link (bell dropdown click-through). */
    public function markRead(Notification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['is_read' => true]);

        return $notification->link
            ? redirect($notification->link)
            : back();
    }

    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}

/*
 * ── View composer sketch for the topbar bell ──────────────────────────────
 * Person 1: register in AppServiceProvider::boot() so every page gets the data:
 *
 *   View::composer('layouts.partials.notification-dropdown', function ($view) {
 *       $view->with([
 *           'unreadCount'   => Notification::where('user_id', auth()->id())
 *                                  ->where('is_read', false)->count(),
 *           'latestUnread'  => Notification::where('user_id', auth()->id())
 *                                  ->where('is_read', false)->latest()->limit(8)->get(),
 *       ]);
 *   });
 */
