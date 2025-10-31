<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        // Get filter
        $filter = $request->get('filter', 'all'); // all, unread, read

        $query = Notification::where('user_id', $userId);

        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($filter === 'read') {
            $query->where('is_read', true);
        }

        $notifications = $query->latest()->paginate(15);

        // Get counts
        $totalCount = Notification::where('user_id', $userId)->count();
        $unreadCount = Notification::where('user_id', $userId)->where('is_read', false)->count();
        $readCount = Notification::where('user_id', $userId)->where('is_read', true)->count();

        return view('notifications.index', compact(
            'notifications',
            'totalCount',
            'unreadCount',
            'readCount',
            'filter'
        ));
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sebagai sudah dibaca');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $userId = auth()->id();

        Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi ditandai sebagai sudah dibaca');
    }

    /**
     * Delete notification.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus');
    }

    /**
     * Delete all read notifications.
     */
    public function deleteAllRead()
    {
        $userId = auth()->id();

        Notification::where('user_id', $userId)
            ->where('is_read', true)
            ->delete();

        return back()->with('success', 'Semua notifikasi yang sudah dibaca berhasil dihapus');
    }
}
