<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PushTokenController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'push_token' => 'required_without:expo_push_token|string|max:255',
            'expo_push_token' => 'required_without:push_token|string|max:255',
            'platform' => 'nullable|in:ios,android',
        ]);

        $token = $request->input('push_token') ?: $request->input('expo_push_token');
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        $user->update([
            'expo_push_token' => $token,
        ]);

        return response()->json(['message' => 'Token enregistré avec succès'], 200);
    }
}
