<?php

namespace App\Core\Auth;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class PortalSessionManager
{
    private function key(Portal $portal): string
    {
        return "akevas_portal_auth.{$portal->value}";
    }

    /**
     * Enregistre les tokens OAuth2 (chiffrés) et le profil utilisateur en session serveur.
     *
     * @param  array<string, mixed>  $user
     */
    public function store(
        Portal $portal,
        string $accessToken,
        ?string $refreshToken,
        array $user,
        ?int $expiresIn = null,
    ): void {
        Session::regenerate();

        Session::put($this->key($portal), [
            'access_token' => Crypt::encryptString($accessToken),
            'refresh_token' => $refreshToken ? Crypt::encryptString($refreshToken) : null,
            'user' => $user,
            'role_id' => (int) ($user['role_id'] ?? $portal->roleId()),
            'expires_at' => $expiresIn ? now()->addSeconds($expiresIn)->timestamp : null,
        ]);
    }

    public function accessToken(Portal $portal): ?string
    {
        $encrypted = Session::get("{$this->key($portal)}.access_token");
        if (!$encrypted) {
            return null;
        }

        try {
            return Crypt::decryptString($encrypted);
        } catch (\Throwable) {
            $this->forget($portal);

            return null;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function user(Portal $portal): ?array
    {
        $user = Session::get("{$this->key($portal)}.user");

        return is_array($user) ? $user : null;
    }

    /**
     * Fusionne les attributs mis à jour dans le profil utilisateur en session serveur.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateUser(Portal $portal, array $attributes): void
    {
        $current = $this->user($portal);
        if ($current === null) {
            return;
        }

        Session::put("{$this->key($portal)}.user", array_merge($current, $attributes));
    }

    public function check(Portal $portal): bool
    {
        $token = $this->accessToken($portal);
        $roleId = Session::get("{$this->key($portal)}.role_id");

        return $token !== null && (int) $roleId === $portal->roleId();
    }

    public function forget(Portal $portal): void
    {
        Session::forget($this->key($portal));
        Session::regenerateToken();
    }
}
