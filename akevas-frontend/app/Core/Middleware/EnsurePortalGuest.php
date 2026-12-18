<?php

namespace App\Core\Middleware;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalGuest
{
    public function __construct(
        private readonly PortalSessionManager $sessions,
    ) {}

    public function handle(Request $request, Closure $next, string $portalName): Response
    {
        $portal = Portal::from($portalName);

        if ($this->sessions->check($portal)) {
            return redirect()->route($portal->homeRoute());
        }

        return $next($request);
    }
}
