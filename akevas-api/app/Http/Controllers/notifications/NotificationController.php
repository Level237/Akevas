<?php

namespace App\Http\Controllers\notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use Illuminate\Support\Facades\Log;
use App\Notifications\WelcomeMarketplaceNotification;

class NotificationController extends Controller
{
    public function welcome(Request $request){

        $request->validate([
            'expo_push_token' => 'required|string',
            'selected_categories' => 'nullable|array', 
        ]);

        $token = $request->input('expo_push_token');

        
        $guest = new Guest($token);

        try {
            
            $guest->notify(new WelcomeMarketplaceNotification());
            
            return response()->json([
                'message' => 'Notification de bienvenue envoyée avec succès'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Erreur envoi notification visiteur: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Erreur lors de l\'envoi de la notification'
            ], 500);
        }
    }
}
