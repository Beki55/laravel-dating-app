<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($notifications);
    }

    public function readAll(Request $request)
    {
        $request->user()->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json(['message' => 'All notifications marked as read']);
    }

    public function markAsRead(Request $request, Notification $notification)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json($notification);
    }

    public function delete(Request $request, Notification $notification)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $notification->delete();

        return response()->json(['message' => 'Notification deleted successfully']);
    }

    public function unreadCount(Request $request)
    {
        $count = $request->user()->notifications()
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_matches' => 'boolean',
            'new_messages' => 'boolean',
            'profile_views' => 'boolean',
            'super_likes' => 'boolean',
            'boosts_used' => 'boolean',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $settings = $request->user()->notification_settings ?? [];
        
        $settings = array_merge($settings, $request->only([
            'new_matches',
            'new_messages', 
            'profile_views',
            'super_likes',
            'boosts_used',
            'email_notifications',
            'push_notifications',
        ]));

        $request->user()->update(['notification_settings' => $settings]);

        return response()->json(['message' => 'Notification settings updated', 'settings' => $settings]);
    }

    public function getSettings(Request $request)
    {
        $defaultSettings = [
            'new_matches' => true,
            'new_messages' => true,
            'profile_views' => true,
            'super_likes' => true,
            'boosts_used' => true,
            'email_notifications' => true,
            'push_notifications' => true,
        ];

        $settings = array_merge($defaultSettings, $request->user()->notification_settings ?? []);

        return response()->json($settings);
    }
}
