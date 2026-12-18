<?php

namespace App\Core\Middleware;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalAuthenticated
{
    public function __construct(
        private readonly PortalSessionManager $sessions,
    ) {}

    public function handle(Request $request, Closure $next, string $portalName): Response
    {
        $portal = Portal::from($portalName);

        if (!$this->sessions->check($portal)) {
            return redirect()->route($portal->loginRoute())
                ->with('error', 'Veuillez vous connecter pour accéder à cet espace.');
        }

        return $next($request);
    }
}
