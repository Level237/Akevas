<?php

namespace App\Core\Http\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Auth\Portal;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalAuthController extends Controller
{
    public function __construct(
        private readonly AuthService $auth,
    ) {}

    public function showLogin(Request $request): View
    {
        /** @var Portal $portal */
        $portal = $request->attributes->get('portal');

        return view('modules.auth.login', [
            'portal' => $portal,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        /** @var Portal $portal */
        $portal = $request->attributes->get('portal');

        $validated = $request->validate([
            'phone_number' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string'],
        ]);

        $response = $this->auth->login(
            portal: $portal,
            phoneNumber: $validated['phone_number'],
            password: $validated['password'],
        );

        if ($response->failed()) {
            return back()
                ->withInput($request->only('phone_number'))
                ->withErrors([
                    'phone_number' => $response->firstError() ?? 'Identifiants invalides ou accès refusé.',
                ]);
        }

        return redirect()->route($portal->homeRoute())
            ->with('success', 'Connexion réussie.');
    }

    public function logout(Request $request): RedirectResponse
    {
        /** @var Portal $portal */
        $portal = $request->attributes->get('portal');

        $this->auth->logout($portal);

        return redirect()->route($portal->loginRoute())
            ->with('success', 'Vous avez été déconnecté.');
    }
}
