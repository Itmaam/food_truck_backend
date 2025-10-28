<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return response()->json([
            'notifications' => $user->notifications()->paginate(10),
            'unread_count' => $user->unreadNotifications()->count()
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'body' => 'required|string',
            'type' => 'required|string',
            'data' => 'nullable|array'
        ]);

        $user = User::find($request->user_id);

        $notification = $user->notifications()->create([
            'type' => $request->type,
            'data' => [
                'title' => $request->title,
                'body' => $request->body,
                'data' => $request->data ?? []
            ]
        ]);

        // Send push notification
        if ($user->fcm_token) {
            $this->sendPushNotification(
                $user->fcm_token,
                $request->title,
                $request->body,
                $request->data ?? []
            );
        }

        return response()->json($notification, 201);
    }

    private function sendPushNotification($token, $title, $body, $data = [])
    {
        $serverKey = env('FIREBASE_SERVER_KEY');

        $payload = [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default'
            ],
            'data' => $data
        ];

        $headers = [
            'Authorization: key=' . $serverKey,
            'Content-Type: application/json'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }
}
