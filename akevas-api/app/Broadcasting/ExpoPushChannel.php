<?php

namespace App\Broadcasting;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExpoPushChannel
{
    /**
     * Create a new channel instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Send an Expo push notification.
     */
   public function send($notifiable, Notification $notification): array|null
{
    $token = $notifiable->expo_push_token ?? null;

    if (! $token) {
        Log::warning('Utilisateur sans token Expo: ' . ($notifiable->id ?? 'unknown'));
        return null;
    }

    $message = $notification->toExpo($notifiable);

    // Construire le payload de base
    $singlePayload = [
        'to' => $token,
        'title' => $message['title'],
        'body' => $message['body'],
        'data' => $message['data'] ?? [],
        'priority' => $message['priority'] ?? 'high',
        'ttl' => 0,
    ];

    // ✅ CORRECTION 1: Ajouter le son UNIQUEMENT si c'est une string valide
    if (isset($message['sound'])) {
        if ($message['sound'] === true) {
            // Si c'est un booléen true, on l'envoie (Expo comprend "son par défaut")
            $singlePayload['sound'] = true;
        } elseif (is_string($message['sound']) && strtolower($message['sound']) !== 'default') {
            // Si c'est une string ET que ce n'est PAS "default", c'est un son custom (ex: 'mon_son.wav')
            $singlePayload['sound'] = $message['sound'];
        }
        // ⚠️ Si c'est la string 'default', on ne fait RIEN. 
        // En omettant la clé 'sound', Expo jouera automatiquement le son système par défaut sans warning.
    }

    // Ajouter subtitle si présent
    if (isset($message['subtitle'])) {
        $singlePayload['subtitle'] = $message['subtitle'];
    }

    // Ajouter categoryId si présent
    if (isset($message['categoryId'])) {
        $singlePayload['categoryId'] = $message['categoryId'];
    }

    // Ajouter config iOS si présente
    if (isset($message['ios'])) {
        $singlePayload['ios'] = $message['ios'];
    }

    // Ajouter config Android si présente
    if (isset($message['android'])) {
        $singlePayload['android'] = $message['android'];
    }

    // ✅ CORRECTION 2: L'API Expo attend un ARRAY de notifications
    $payload = [$singlePayload];

    $response = Http::withHeaders([
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
    ])->post('https://exp.host/--/api/v2/push/send', $payload);

    // 🚀 AJOUTE CE LOG POUR VOIR LA RÉPONSE EXACTE D'EXPO
        \Illuminate\Support\Facades\Log::info('RÉPONSE BRUTE D\'EXPO', [
            'token_used' => substr($token, 0, 30) . '...',
            'http_status' => $response->status(),
            'expo_response' => $response->json()
        ]);

    if ($response->failed()) {
        Log::error('Échec envoi notification Expo', ['response' => $response->json()]);
    }

    // Retourner la première réponse du tableau
    return $response->json()[0] ?? null;
}
    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user): array|bool
    {
        //
    }
}
