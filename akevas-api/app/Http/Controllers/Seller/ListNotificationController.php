<?php

namespace App\Http\Controllers\Seller;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ListNotificationController extends Controller
{
    public function list()
    {
        $user = Auth::guard('api')->user();

        return $user->notifications()
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();
    }

    public function recentNotification()
    {
        $user = Auth::guard('api')->user();

        return $user->notifications()
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
    }

    public function getNotification($notificationId)
    {
        $user = Auth::guard('api')->user();
        $notification = $user->notifications()->where('id', $notificationId)->first();

        if ($notification && is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return $notification;
    }

    public function markAsRead($notificationId)
    {
        $user = Auth::guard('api')->user();
        $notification = $user->notifications()->where('id', $notificationId)->first();

        if (!$notification) {
            return response()->json(['message' => 'Notification introuvable'], 404);
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return response()->json(['success' => true, 'id' => $notification->id]);
    }

    public function markAllAsRead()
    {
        $user = Auth::guard('api')->user();
        $user->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }
}
