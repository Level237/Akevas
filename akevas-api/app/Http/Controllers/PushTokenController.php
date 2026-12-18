<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PushTokenController extends Controller
{
    public function update(Request $request)
       {
           $request->validate([
               'push_token' => 'required|string',
               'platform' => 'required|in:ios,android',
           ]);

           // Mettre à jour l'utilisateur connecté (assure-toi d'utiliser Sanctum/Passport)
           $request->user()->update([
               'expo_push_token' => $request->push_token,
           ]);

           return response()->json(['message' => 'Token enregistré avec succès'], 200);
       }
}
