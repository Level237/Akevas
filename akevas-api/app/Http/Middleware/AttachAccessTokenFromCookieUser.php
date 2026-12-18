<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AttachAccessTokenFromCookieUser
{
    
    public function handle(Request $request, Closure $next)
    {
        $origin = (string) $request->headers->get('origin', '');
        $host = parse_url($origin, PHP_URL_HOST) ?? '';

        if ($host === 'seller.akevas.com') {
            $cookieName = 'accessTokenSeller';
        } elseif ($host === 'delivery.akevas.com') {
            $cookieName = 'accessTokenDelivery';
        } else {
            $cookieName = 'accessToken'; // client / admin
        }

        // 1. Vérifier si l'en-tête Authorization est déjà présent (pour ne pas écraser)
        if (!$request->headers->has('Authorization') && $request->cookie($cookieName)) {
            $accessToken = $request->cookie($cookieName);
            $request->headers->set('Authorization', 'Bearer ' . $accessToken);
        }

        return $next($request);
    }
}
