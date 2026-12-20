<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Services\GeoApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientAuthController extends Controller
{
    public function __construct(
        private readonly AuthService $auth,
        private readonly GeoApiService $geo,
    ) {}

    public function showRegister(): View
    {
        $locations = $this->geo->getLocations();

        return view('modules.client.auth.register', [
            'towns' => $locations['towns'],
            'quarters' => $locations['quarters'],
        ]);
    }

    public function locations(): JsonResponse
    {
        return response()->json($this->geo->getLocations());
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'userName' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone_number' => ['required', 'string', 'min:8', 'max:30'],
            'town_id' => ['nullable', 'string', 'max:50'],
            'residence' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $cleanPhone = preg_replace('/^\+?237\s*/', '', trim($validated['phone_number'])) ?? trim($validated['phone_number']);

        $response = $this->auth->registerClient([
            'userName' => $validated['userName'],
            'email' => $validated['email'],
            'phone_number' => $cleanPhone,
            'residence' => $validated['residence'],
            'password' => $validated['password'],
        ]);

        if ($response->failed()) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(!empty($response->errors)
                    ? $response->errors
                    : ['email' => $response->firstError() ?? 'Inscription impossible.']);
        }

        return redirect()->route('client.account')->with('success', 'Bienvenue sur Akevas ! Votre compte a été créé.');
    }

    public function showForgotPassword(): View
    {
        return view('modules.client.auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $response = $this->auth->sendPasswordOtp($validated['email']);
        if ($response->failed()) {
            return back()->withInput()->withErrors(['email' => $response->firstError() ?? 'Erreur lors de l\'envoi du code.']);
        }

        session(['akevas_reset_email' => $validated['email']]);

        return redirect()->route('client.password.verify.form')
            ->with('success', 'Si cet email existe, un code à 6 chiffres vient d\'être envoyé.');
    }

    public function showVerifyOtp(): View
    {
        return view('modules.client.auth.verify-otp', [
            'email' => session('akevas_reset_email', ''),
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $response = $this->auth->verifyPasswordOtp($validated['email'], $validated['otp']);
        if ($response->failed() || !is_array($response->data) || empty($response->data['temp_token'])) {
            return back()->withInput()->withErrors(['otp' => $response->firstError() ?? 'Code invalide ou expiré.']);
        }

        session([
            'akevas_reset_email' => $validated['email'],
            'akevas_reset_token' => $response->data['temp_token'],
        ]);

        return redirect()->route('client.password.reset.form');
    }

    public function showResetPassword(): View|RedirectResponse
    {
        if (!session('akevas_reset_token') || !session('akevas_reset_email')) {
            return redirect()->route('client.password.forgot');
        }

        return view('modules.client.auth.reset-password', [
            'email' => session('akevas_reset_email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = (string) session('akevas_reset_email', '');
        $tempToken = (string) session('akevas_reset_token', '');

        $response = $this->auth->resetPassword($email, $tempToken, $validated['password'], $request->input('password_confirmation', ''));
        if ($response->failed()) {
            return back()->withErrors(['password' => $response->firstError() ?? 'Impossible de réinitialiser le mot de passe.']);
        }

        session()->forget(['akevas_reset_email', 'akevas_reset_token']);

        return redirect()->route('client.login')->with('success', 'Mot de passe modifié avec succès ! Vous pouvez vous connecter.');
    }
}
