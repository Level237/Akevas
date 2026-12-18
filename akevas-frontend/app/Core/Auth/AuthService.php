<?php

namespace App\Core\Auth;

use App\Core\Api\AkevasApiClient;
use App\Core\Api\ApiResponse;

class AuthService
{
    public function __construct(
        private readonly AkevasApiClient $api,
        private readonly PortalSessionManager $sessions,
    ) {}

    public function login(Portal $portal, string $phoneNumber, string $password): ApiResponse
    {
        $response = $this->api->post('login/mobile', [
            'phone_number' => $phoneNumber,
            'password' => $password,
            'role_id' => $portal->roleId(),
        ]);

        if ($response->failed()) {
            return $response;
        }

        $payload = is_array($response->data) ? $response->data : [];
        $accessToken = $payload['access_token'] ?? null;
        $user = $payload['user'] ?? null;

        if (!is_string($accessToken) || !is_array($user)) {
            return new ApiResponse(
                ok: false,
                status: 502,
                message: 'Réponse d\'authentification inattendue du serveur.',
            );
        }

        if ((int) ($user['role_id'] ?? 0) !== $portal->roleId()) {
            return new ApiResponse(
                ok: false,
                status: 403,
                message: 'Vous n\'avez pas les droits d\'accès à ce portail.',
            );
        }

        $this->sessions->store(
            portal: $portal,
            accessToken: $accessToken,
            refreshToken: $payload['refresh_token'] ?? null,
            user: $user,
            expiresIn: isset($payload['expires_in']) ? (int) $payload['expires_in'] : null,
        );

        return $response;
    }

    public function logout(Portal $portal): void
    {
        if ($this->sessions->check($portal)) {
            $this->api->for($portal)->post('v1/logout');
        }

        $this->sessions->forget($portal);
    }

    public function sendPasswordOtp(string $email): ApiResponse
    {
        return $this->api->post('password/forgot', ['email' => $email]);
    }

    public function verifyPasswordOtp(string $email, string $otp): ApiResponse
    {
        return $this->api->post('password/verify', [
            'email' => $email,
            'otp' => $otp,
        ]);
    }

    public function resetPassword(string $email, string $tempToken, string $password, string $passwordConfirmation): ApiResponse
    {
        return $this->api->post('password/reset', [
            'email' => $email,
            'temp_token' => $tempToken,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ]);
    }

    /**
     * @param  array{userName: string, email: string, phone_number: string, residence: string, password: string}  $payload
     */
    public function registerClient(array $payload): ApiResponse
    {
        $response = $this->api->post('register', $payload);

        if ($response->failed()) {
            return $response;
        }

        // Connexion automatique BFF juste après l'inscription
        return $this->login(Portal::Client, $payload['phone_number'], $payload['password']);
    }
}
