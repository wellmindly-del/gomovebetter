<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminNotification;
use App\Services\AdminNotificationService;

class NotificationController extends Controller
{
    /**
     * Get unread notifications count (AJAX)
     */
    public function unreadCount()
    {
        $count = AdminNotification::unread()->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications dropdown ke liye
     */
    public function recent()
    {
        $notifications = AdminNotification::recent(8)->get();
        $unreadCount = AdminNotification::unread()->count();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark single notification as read
     */
    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->markAsRead();
        
        return response()->json(['success' => true]);
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead()
    {
        AdminNotification::markAllAsRead();
        
        return response()->json(['success' => true]);
    }

    /**
     * Show all notifications page
     */
    // public function index(Request $request)
    // {
    //     $filter = $request->get('filter', 'all'); // all, unread, read
        
    //     $query = AdminNotification::latest();
        
    //     if ($filter === 'unread') {
    //         $query->unread();
    //     } elseif ($filter === 'read') {
    //         $query->where('is_read', true);
    //     }
        
    //     // $notifications = $query->paginate(20)->appends($request->query());
    //      $perPage = $request->get('entries', 10);
    //     $notifications = AdminNotification::latest()->paginate($perPage);
    //     $stats = [
    //         'total' => AdminNotification::count(),
    //         'unread' => AdminNotification::unread()->count(),
    //         'read' => AdminNotification::where('is_read', true)->count(),
    //     ];
        
    //     return view('admin.notifications.index', compact('notifications', 'stats', 'filter'));
    // }

    public function index(Request $request)
{
    $filter = $request->get('filter', 'all');
    $perPage = $request->get('entries', 10);

    $query = AdminNotification::latest();

    if ($filter === 'unread') {
        $query->where('is_read', false);
    } elseif ($filter === 'read') {
        $query->where('is_read', true);
    }

    $notifications = $query->paginate($perPage)->appends($request->query());

    $stats = [
        'total'  => AdminNotification::count(),
        'unread' => AdminNotification::where('is_read', false)->count(),
        'read'   => AdminNotification::where('is_read', true)->count(),
    ];

    return view('admin.notifications.index', compact('notifications', 'stats', 'filter'));
}

    /**
     * Delete notification 
     */
    public function destroy($id)
    {
        AdminNotification::findOrFail($id)->delete();
        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Clear all notifications
     */
    public function clearAll()
    {
        AdminNotification::truncate();
        return back()->with('success', 'All notifications cleared.');
    }
}