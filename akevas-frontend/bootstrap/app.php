<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'portal.context' => \App\Core\Middleware\SetPortalContext::class,
            'portal.auth' => \App\Core\Middleware\EnsurePortalAuthenticated::class,
            'portal.guest' => \App\Core\Middleware\EnsurePortalGuest::class,
            'admin.headers' => \App\Core\Middleware\AdminSecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Les fichiers envoyés sont trop volumineux. Veuillez choisir des images plus légères.',
                ], 413);
            }

            return redirect()->back()->withErrors([
                'files' => 'Les fichiers envoyés dépassent la taille maximale autorisée par le serveur. Veuillez utiliser des images plus légères.',
            ]);
        });
    })->create();
