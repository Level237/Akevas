<?php

namespace App\Http\Controllers\Auth;


use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\Auth\LoginService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Repositories\GetClientRepository;

use App\Services\Auth\GenerateTokenUserService;

class LoginController extends Controller
{



public function checkGoogleLogin(Request $request)
{
    $request->validate(['id_token' => 'required|string']);

    $client = new \Google_Client(['client_id' => config('services.google.client_id')]);
    
    try {
        $payload = $client->verifyIdToken($request->id_token);
        if (!$payload) {
            return response()->json(['message' => 'Token Google invalide'], 401);
        }

        $email = $payload['email'];
        $googleId = $payload['sub'];

        $user = User::where('email', $email)->orWhere('google_id', $googleId)->first();

        if ($user) {
            // 🚨 Vérification du rôle (Client uniquement = 3)
            if ($user->role_id !== 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet email est associé à un compte professionnel. Veuillez utiliser un email personnel.',
                    'status' => 'role_mismatch'
                ], 403);
            }

            // Génération du mot de passe temporaire et mise à jour
            $tempPassword = \Illuminate\Support\Str::random(16);
            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($tempPassword),
                'google_id' => $googleId,
                'role_id' => 3
            ]);

            // Appel à ton service Passport existant
            $clientData = (new \App\Repositories\GetClientRepository())->getClient();
            $tokenResponse = (new \App\Services\Auth\GenerateTokenUserService())->generate(
                $clientData, $user->toArray(), $tempPassword, $request
            );

            // 🚀 CONSTRUCTION DE LA RÉPONSE STANDARDISÉE
            $tokenData = json_decode($tokenResponse->getContent(), true);
            if ($request->has('expo_push_token') && $request->expo_push_token) {
                $user->update(['expo_push_token' => $request->expo_push_token]);
            }
            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie via Google',
                'data' => [
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'],
                    'token_type' => 'Bearer',
                    'expires_in' => config('passport.token_ttl') ?? 31536000,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->userName,
                        'phone_number' => $user->phone_number,
                        'role_id' => $user->role_id,
                    ]
                ]
            ], 200);
        }

        // Si l'utilisateur n'existe pas
        return response()->json([
            'success' => false,
            'message' => 'Compte non trouvé',
            'status' => 'needs_phone',
            'data' => [
                'email' => $email,
                'name' => $payload['name'] ?? 'Utilisateur',
                'google_id' => $googleId
            ]
        ], 404);

    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Erreur Google Login: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
    }
}

public function linkGoogleWithPhone(Request $request)
{
    // 1. Validation stricte
    $request->validate([
        'id_token' => 'required|string',
        'phone_number' => 'required|string|unique:users,phone_number',
        'role_id' => 'nullable|integer|in:3', // Sécurité : seul le rôle client (3) est autorisé à l'inscription Google
    ]);

    $client = new \Google_Client(['client_id' => config('services.google.web_client_id')]);
    
    try {
        // 2. Vérification du token Google
        $payload = $client->verifyIdToken($request->id_token);
        if (!$payload) {
            return response()->json([
                'success' => false,
                'message' => 'Token Google invalide ou expiré'
            ], 401);
        }

        // 3. Génération d'un mot de passe temporaire (requis par Passport)
        $tempPassword = \Illuminate\Support\Str::random(16);

        // 4. Création du compte avec le VRAI numéro de téléphone fourni (rôle client forcé)
        $user = new User([
            'userName' => $payload['name'] ?? 'Utilisateur Akevas',
            'email' => $payload['email'],
            'phone_number' => $request->phone_number,
            'password' => \Illuminate\Support\Facades\Hash::make($tempPassword),
            'expo_push_token' => $request->expo_push_token ?? null,
        ]);
        $user->google_id = $payload['sub'];
        $user->role_id = 3; // Sécurité : toujours client
        $user->email_verified_at = now();
        $user->save();

        // 5. 🚀 GÉNÉRATION DU TOKEN VIA TON SERVICE EXISTANT
        $clientData = (new \App\Repositories\GetClientRepository())->getClient();
        
        $tokenResponse = (new \App\Services\Auth\GenerateTokenUserService())->generate(
            $clientData, 
            $user->toArray(), 
            $tempPassword, 
            $request
        );

        // 6. 🎯 CONSTRUCTION DE LA RÉPONSE STANDARDISÉE
        $tokenData = json_decode($tokenResponse->getContent(), true);

        return response()->json([
            'success' => true,
            'message' => 'Inscription et connexion réussies via Google',
            'data' => [
                'access_token' => $tokenData['access_token'],
                'refresh_token' => $tokenData['refresh_token'],
                'token_type' => 'Bearer',
                'expires_in' => config('passport.token_ttl') ?? 31536000,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->userName,
                    'phone_number' => $user->phone_number,
                    'role_id' => $user->role_id,
                ]
            ]
        ], 200);

    } catch (\Illuminate\Database\QueryException $e) {
        // Gestion spécifique de l'erreur "numéro de téléphone déjà utilisé"
        if ($e->getCode() == '23000') { 
            return response()->json([
                'success' => false,
                'message' => 'Ce numéro de téléphone est déjà associé à un autre compte.'
            ], 400);
        }
        
        \Illuminate\Support\Facades\Log::error('Erreur DB Google Link: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Erreur lors de la création du compte'], 500);
        
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Erreur Google Link: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Erreur serveur inattendue'], 500);
    }
}

public function loginWithGoogle(Request $request)
{
    $request->validate([
        'id_token' => 'required|string',
    ]);

    $client = new \Google_Client(['client_id' => config('services.google.client_id')]);
    
    try {
        $payload = $client->verifyIdToken($request->id_token);
        
        if ($payload) {
            $googleId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'] ?? '';
            $avatar = $payload['picture'] ?? null;

            $user = User::where('email', $email)->orWhere('google_id', $googleId)->first();

            if ($user && $user->role_id !== 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet email est associé à un compte professionnel.',
                ], 403);
            }

            if (!$user) {
                $user = new User([
                    'userName' => $name ?: 'Utilisateur Akevas',
                    'email' => $email,
                    'password' => Hash::make(\Illuminate\Support\Str::random(32)),
                ]);
                $user->google_id = $googleId;
                $user->role_id = 3;
                $user->email_verified_at = now();
                $user->save();
            }

            $token = $user->createToken('mobile-app', ['customer'])->accessToken;

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->userName,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'role_id' => $user->role_id,
                ],
                'access_token' => $token,
            ]);
        }
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token Google invalide'], 401);
    }
}
    
    public function login(Request $request)
    {

        try {
            $valid = validator($request->only('phone_number', 'password', 'role_id'), [
                'phone_number' => 'required|string|exists:users',
                'password' => 'required|string',
                'role_id' => 'required|integer|exists:roles,id',
            ]);

            if ($valid->fails()) {
                return response()->json(['error' => "le numero de telephone ou le mot de passe sont incorrect"], 400);
            }
            $data = request()->only('phone_number', 'password');
            $loginUser = (new LoginService())->login($data);
            $client = (new GetClientRepository())->getClient();

            if ($request->role_id != $loginUser['role_id']) {
                return response()->json(['message' => "vous n'avez pas les droits d'acces à cette application"], 403);
            }
            $tokenUser = (new GenerateTokenUserService())->generate($client, $loginUser, $data['password'], $request);

            $tokenData = json_decode($tokenUser->getContent(), true);
            $origin = (string) $request->headers->get('origin', '');

            if ($tokenUser->getStatusCode() === 200) {
                $accessToken = $tokenData['access_token'];
                $refreshToken = $tokenData['refresh_token'];

                $domain = config('app.env') === 'production' ? '.akevas.com' : null;
                $secure = config('app.env') === 'production';
                $sameSite = config('app.env') === 'production' ? 'lax' : 'lax';
                $cookieNameAccess = 'accessToken';
                $cookieNameRefresh = 'refreshToken';

                if (config('app.env') === 'production') {
                    if (str_contains($origin, 'seller.akevas.com')) {
                        $cookieNameAccess = 'accessTokenSeller';
                        $cookieNameRefresh = 'refreshTokenSeller';
                    } elseif (str_contains($origin, 'delivery.akevas.com')) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Login success',
                            'access_token' => $accessToken,
                            'refresh_token' => $refreshToken
                        ], 200);
                    }
                }

                return response()->json(['message' => 'Login success'], 200)->cookie(
                    $cookieNameAccess,
                    $accessToken,
                    config('passport.token_ttl'),
                    '/',
                    $domain,
                    $secure,
                    true,
                    false,
                    $sameSite
                )
                    ->cookie(
                        $cookieNameRefresh,
                        $refreshToken,
                        60 * 24 * 30,
                        '/',
                        $domain,
                        $secure,
                        true,
                        false,
                        $sameSite
                    );
            }
        } catch (\Exception $e) {
            Log::error('Login failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la connexion.',
            ], 500);
        }
    }

    public function loginwithToken(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'password' => 'required|string',
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        try {
            // 2. Authentification de l'utilisateur
            $data = $request->only('phone_number', 'password');
            $loginUser = (new LoginService())->login($data);

            if ($loginUser == "404") {
                return response()->json([
                    'code' => "404",
                    'message' => "Utilisateur non trouvé."
                ], 404);
            }
            // Récupération du client Passport
            $client = (new GetClientRepository())->getClient();

            // 3. Vérification du rôle (Sécurité)
            if ($request->role_id != $loginUser['role_id']) {
                return response()->json([
                    'success' => false,
                    'message' => "Vous n'avez pas les droits d'accès à cette application."
                ], 403);
            }

            // 4. Génération du Token
            $tokenResponse = (new GenerateTokenUserService())->generate($client, $loginUser, $data['password'], $request);
            $tokenData = json_decode($tokenResponse->getContent(), true);

            // 5. Retour du Token dans le JSON
            if ($tokenResponse->getStatusCode() === 200) {

                $user = \App\Models\User::find($loginUser['id']);

                if ($request->has('expo_push_token') && $request->expo_push_token) {
                    Log::info('Updating expo_push_token for user ID: ' . $request->expo_push_token);
                $user->update(['expo_push_token' => $request->expo_push_token]);
                }
                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie',
                    'data' => [
                        'access_token' => $tokenData['access_token'],
                        'refresh_token' => $tokenData['refresh_token'],
                        'token_type' => 'Bearer',
                        'expires_in' => config('passport.token_ttl'), // Utile pour le frontend
                        // Optionnel : renvoyer les infos user pour éviter une requête /me
                        'user' => [
                            'id' => $loginUser['id'],
                            'name' => $loginUser['userName'],
                            'phone_number' => $loginUser['phone_number'],
                            'email' => $loginUser['email'],
                            'role_id' => $loginUser['role_id'],
                        ]
                    ]
                ], 200);
            }

            // Cas où la génération de token échoue
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du token.'
            ], $tokenResponse->getStatusCode());

        } catch (\Exception $e) {
            Log::error('Mobile login failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.',
            ], 500);
        }
    }
}
