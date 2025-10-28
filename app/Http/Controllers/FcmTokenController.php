<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FcmToken;

class FcmTokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'device_type' => 'nullable|string|in:android,ios,web',
        ]);

        $user = Auth::user() ?? null;

        FcmToken::updateOrCreate(
            ['user_id' => is_null($user) ? null : $user->id, 'token' => $request->token],
            ['device_type' => $request->device_type]
        );

        return response()->json(['message' => 'FCM token stored successfully.'], 200);
    }
}
