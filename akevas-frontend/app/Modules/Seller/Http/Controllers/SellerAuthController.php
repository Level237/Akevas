<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Auth\Portal;
use App\Core\Services\CatalogApiService;
use App\Core\Services\GeoApiService;
use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerAuthController extends Controller
{
    public function __construct(
        private readonly GeoApiService $geo,
        private readonly CatalogApiService $catalog,
        private readonly SellerApiService $sellers,
        private readonly AuthService $auth,
    ) {}

    public function showRegister(): View
    {
        $towns = $this->geo->getTowns();
        $quarters = $this->geo->getQuarters();
        $genders = $this->catalog->getGenders();

        return view('modules.seller.auth.register', [
            'towns' => $towns,
            'quarters' => $quarters,
            'genders' => $genders,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:100'],
            'lastName' => ['nullable', 'string', 'max:100'],
            'userName' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone_number' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
            'shop_name' => ['required', 'string', 'max:150'],
            'shop_description' => ['nullable', 'string', 'max:1500'],
            'town_id' => ['required', 'string'],
            'quarter_id' => ['required', 'string'],
            'street' => ['nullable', 'string', 'max:255'],
            'shop_type' => ['nullable', 'string', 'max:50'],
            'genders' => ['nullable', 'array'],
            'categories' => ['nullable', 'array'],
            'shop_profile' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_front' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_back' => ['nullable', 'image', 'max:5120'],
            'identity_card_with_the_person' => ['nullable', 'image', 'max:5120'],
        ], [
            'firstName.required' => 'Veuillez renseigner votre prénom.',
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'phone_number.required' => 'Veuillez renseigner votre numéro de téléphone.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'shop_name.required' => 'Veuillez renseigner le nom de votre boutique.',
            'town_id.required' => 'Veuillez sélectionner une ville.',
            'quarter_id.required' => 'Veuillez sélectionner un quartier.',
        ]);

        $cleanPhone = preg_replace('/^\+?237\s*/', '', trim($validated['phone_number'])) ?? trim($validated['phone_number']);
        $fullName = trim($validated['userName'] ?? ($validated['firstName'].' '.($validated['lastName'] ?? '')));

        $fields = [
            'userName' => $fullName,
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'] ?? '',
            'email' => $validated['email'],
            'phone_number' => $cleanPhone,
            'password' => $validated['password'],
            'shop_name' => $validated['shop_name'],
            'shop_description' => $validated['shop_description'] ?? '',
            'town_id' => $validated['town_id'],
            'quarter_id' => $validated['quarter_id'],
            'street' => $validated['street'] ?? '',
            'shop_type' => $validated['shop_type'] ?? 'retail',
            'genders' => $validated['genders'] ?? [],
            'categories' => $validated['categories'] ?? [],
        ];

        $files = array_filter([
            'shop_profile' => $request->file('shop_profile'),
            'identity_card_in_front' => $request->file('identity_card_in_front'),
            'identity_card_in_back' => $request->file('identity_card_in_back'),
            'identity_card_with_the_person' => $request->file('identity_card_with_the_person'),
        ]);

        $response = $this->sellers->createSeller($fields, $files);
        if ($response->failed()) {
            return back()
                ->withInput($request->except(['password', 'shop_profile', 'identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person']))
                ->withErrors(['register' => $response->firstError() ?? 'Impossible de créer votre compte vendeur.']);
        }

        // Connexion automatique au portail vendeur
        $login = $this->auth->login(Portal::Seller, $cleanPhone, $validated['password']);
        if ($login->failed()) {
            return redirect()->route('seller.login')
                ->with('success', 'Votre boutique a été créée avec succès. Connectez-vous pour accéder à votre tableau de bord.');
        }

        return redirect()->route('seller.dashboard')
            ->with('success', 'Bienvenue sur Akevas Vendeur ! Votre dossier est en cours de vérification.');
    }
}
