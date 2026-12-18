<?php

namespace App\Core\Middleware;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetPortalContext
{
    public function __construct(
        private readonly PortalSessionManager $sessions,
    ) {}

    public function handle(Request $request, Closure $next, string $portalName): Response
    {
        $portal = Portal::from($portalName);

        $request->attributes->set('portal', $portal);
        View::share('currentPortal', $portal);
        View::share('portalUser', $this->sessions->user($portal));
        View::share('portalAuthenticated', $this->sessions->check($portal));

        return $next($request);
    }
}
