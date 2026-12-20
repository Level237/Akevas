<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Auth\Portal;
use App\Core\Services\GeoApiService;
use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerAuthController extends Controller
{
    private const SESSION_KEY = 'seller_registration';

    public function __construct(
        private readonly GeoApiService $geo,
        private readonly SellerApiService $sellers,
        private readonly AuthService $auth,
    ) {}

    public function checkContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $cleanPhone = $this->cleanPhone($validated['phone']);
        $response = $this->sellers->checkEmailAndPhone($validated['email'], $cleanPhone);
        $data = is_array($response->data) ? $response->data : [];
        $exists = !empty($data['exists']) || !empty($data['email_exists']) || !empty($data['phone_exists']);

        if ($response->failed() || $exists) {
            return response()->json([
                'ok' => false,
                'message' => $response->firstError() ?? $response->message ?? 'Ce mail ou ce numéro de téléphone existe déjà.',
            ], 422);
        }

        return response()->json(['ok' => true]);
    }

    public function categoriesByGender(string $genderId): JsonResponse
    {
        return response()->json([
            'categories' => $this->sellers->getCategoryByGender($genderId),
        ]);
    }

    public function locations(): JsonResponse
    {
        return response()->json($this->geo->getLocations());
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 1 : Informations personnelles (16.7%)
    |--------------------------------------------------------------------------
    */
    public function showPersonalInfo(): View
    {
        return view('modules.seller.auth.registration.personal-info', [
            'personal' => $this->draft()['personal'] ?? [],
        ]);
    }

    public function storePersonalInfo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:100'],
            'lastName' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone_number' => ['required', 'string', 'max:30'],
            'birthDate' => ['required', 'date'],
            'nationality' => ['required', 'string', 'max:100'],
        ], [
            'firstName.required' => 'Veuillez renseigner votre prénom.',
            'lastName.required' => 'Veuillez renseigner votre nom.',
            'email.required' => 'Veuillez renseigner votre adresse e-mail.',
            'email.email' => 'Votre email doit être valide (exemple : martin@akevas.com).',
            'phone_number.required' => 'Veuillez renseigner votre numéro de téléphone.',
            'birthDate.required' => 'Veuillez renseigner votre date de naissance.',
            'nationality.required' => 'Veuillez renseigner votre nationalité.',
        ]);

        $cleanPhone = $this->cleanPhone($validated['phone_number']);
        $check = $this->sellers->checkEmailAndPhone($validated['email'], $cleanPhone);
        $checkData = is_array($check->data) ? $check->data : [];
        $exists = !empty($checkData['exists']) || !empty($checkData['email_exists']) || !empty($checkData['phone_exists']);

        if ($check->failed() || $exists) {
            return back()
                ->withInput()
                ->withErrors(['email' => $check->firstError() ?? $check->message ?? 'Ce mail ou ce numéro de téléphone existe déjà.']);
        }

        $draft = $this->ensureDraft();
        $draft['personal'] = [
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'email' => $validated['email'],
            'phone_number' => $cleanPhone,
            'birthDate' => $validated['birthDate'],
            'nationality' => $validated['nationality'],
        ];
        $this->saveDraft($draft);

        return redirect()->route('seller.register.identity');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 2 : Identification nationale (33.4%)
    |--------------------------------------------------------------------------
    */
    public function showIdentityInfo(): View|RedirectResponse
    {
        if (!$this->hasPersonal()) {
            return redirect()->route('seller.register.personal');
        }

        return view('modules.seller.auth.registration.identity-info', [
            'identity' => $this->draft()['identity'] ?? [],
        ]);
    }

    public function storeIdentityInfo(Request $request): RedirectResponse
    {
        if (!$this->hasPersonal()) {
            return redirect()->route('seller.register.personal');
        }

        $existing = $this->draft()['identity'] ?? [];

        $rules = [];
        foreach (['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person'] as $field) {
            $hasExisting = !empty($existing[$field]) && Storage::disk('local')->exists($existing[$field]);
            $rules[$field] = [$hasExisting ? 'nullable' : 'required', 'image', 'max:5120'];
        }

        $request->validate($rules, [
            'identity_card_in_front.required' => 'Veuillez ajouter la photo recto de votre CNI ou passeport.',
            'identity_card_in_back.required' => 'Veuillez ajouter la photo verso de votre CNI.',
            'identity_card_with_the_person.required' => 'Veuillez ajouter la photo de vous tenant votre CNI.',
        ]);

        $draft = $this->ensureDraft();
        $dir = "seller-onboarding/{$draft['draft_id']}";
        $identity = $draft['identity'] ?? [];

        foreach (['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person'] as $field) {
            if ($request->hasFile($field)) {
                if (!empty($identity[$field])) {
                    Storage::disk('local')->delete($identity[$field]);
                }
                $identity[$field] = $request->file($field)->store($dir, 'local');
            }
        }

        $draft['identity'] = $identity;
        $this->saveDraft($draft);

        return redirect()->route('seller.register.shop');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 3 : Informations de la boutique (50.1%)
    |--------------------------------------------------------------------------
    */
    public function showShopInfo(): View|RedirectResponse
    {
        if (!$this->hasPersonal()) {
            return redirect()->route('seller.register.personal');
        }
        if (!$this->hasIdentity()) {
            return redirect()->route('seller.register.identity');
        }

        $shop = $this->draft()['shop'] ?? [];
        $initialCategories = [];
        if (!empty($shop['shop_gender'])) {
            $initialCategories = $this->sellers->getCategoryByGender($shop['shop_gender']);
        }

        return view('modules.seller.auth.registration.shop-info', [
            'shop' => $shop,
            'initialCategories' => $initialCategories,
        ]);
    }

    public function storeShopInfo(Request $request): RedirectResponse
    {
        if (!$this->hasPersonal()) {
            return redirect()->route('seller.register.personal');
        }
        if (!$this->hasIdentity()) {
            return redirect()->route('seller.register.identity');
        }

        $existing = $this->draft()['shop'] ?? [];
        $hasLogo = !empty($existing['shop_profile']) && Storage::disk('local')->exists($existing['shop_profile']);
        $hasImages = !empty($existing['images']) && is_array($existing['images']) && count($existing['images']) > 0;

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:150'],
            'shop_description' => ['required', 'string', 'max:2000'],
            'shop_gender' => ['required', 'in:1,2,3,4'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['string'],
            'shop_profile' => [$hasLogo ? 'nullable' : 'required', 'image', 'max:5120'],
            'images' => [$hasImages ? 'nullable' : 'required', 'array', 'min:1', 'max:6'],
            'images.*' => ['image', 'max:5120'],
        ], [
            'shop_name.required' => 'Veuillez renseigner le nom de votre boutique.',
            'shop_description.required' => 'Veuillez décrire votre boutique.',
            'shop_gender.required' => 'Veuillez sélectionner le genre de votre boutique.',
            'categories.required' => 'Veuillez sélectionner au moins une catégorie.',
            'shop_profile.required' => 'Veuillez ajouter le logo / profil de votre boutique.',
            'images.required' => 'Veuillez ajouter au moins une photo de votre boutique ou de vos produits.',
        ]);

        $draft = $this->ensureDraft();
        $dir = "seller-onboarding/{$draft['draft_id']}";
        $shop = [
            'shop_name' => $validated['shop_name'],
            'shop_description' => $validated['shop_description'],
            'shop_gender' => (string) $validated['shop_gender'],
            'categories' => array_values(array_map('strval', $validated['categories'])),
            'shop_profile' => $existing['shop_profile'] ?? null,
            'images' => $existing['images'] ?? [],
        ];

        if ($request->hasFile('shop_profile')) {
            if (!empty($shop['shop_profile'])) {
                Storage::disk('local')->delete($shop['shop_profile']);
            }
            $shop['shop_profile'] = $request->file('shop_profile')->store($dir, 'local');
        }

        if ($request->hasFile('images')) {
            foreach ($shop['images'] as $oldImg) {
                Storage::disk('local')->delete($oldImg);
            }
            $paths = [];
            foreach ($request->file('images') as $file) {
                $paths[] = $file->store($dir, 'local');
            }
            $shop['images'] = $paths;
        }

        $draft['shop'] = $shop;
        $this->saveDraft($draft);

        return redirect()->route('seller.register.type');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 4 : Type de vendeur (66.8%)
    |--------------------------------------------------------------------------
    */
    public function showSellerType(): View|RedirectResponse
    {
        if ($redirect = $this->guardUpTo('shop')) {
            return $redirect;
        }

        return view('modules.seller.auth.registration.seller-type', [
            'type' => $this->draft()['type'] ?? [],
        ]);
    }

    public function storeSellerType(Request $request): RedirectResponse
    {
        if ($redirect = $this->guardUpTo('shop')) {
            return $redirect;
        }

        $validated = $request->validate([
            'isWholesaler' => ['required', 'in:0,1,2'],
            'product_type' => ['required', 'in:0,1,2'],
        ], [
            'isWholesaler.required' => 'Veuillez sélectionner votre type de vendeur.',
            'product_type.required' => 'Veuillez sélectionner le type de vos produits.',
        ]);

        $draft = $this->ensureDraft();
        $draft['type'] = [
            'isWholesaler' => (string) $validated['isWholesaler'],
            'product_type' => (string) $validated['product_type'],
        ];
        $this->saveDraft($draft);

        return redirect()->route('seller.register.address');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 5 : Adresse (83.5%)
    |--------------------------------------------------------------------------
    */
    public function showAddressInfo(): View|RedirectResponse
    {
        if ($redirect = $this->guardUpTo('type')) {
            return $redirect;
        }

        $locations = $this->geo->getLocations();

        return view('modules.seller.auth.registration.address-info', [
            'address' => $this->draft()['address'] ?? [],
            'towns' => $locations['towns'],
            'quarters' => $locations['quarters'],
        ]);
    }

    public function storeAddressInfo(Request $request): RedirectResponse
    {
        if ($redirect = $this->guardUpTo('type')) {
            return $redirect;
        }

        $validated = $request->validate([
            'town_id' => ['required', 'string'],
            'quarter_id' => ['required', 'string'],
        ], [
            'town_id.required' => 'Veuillez sélectionner une ville.',
            'quarter_id.required' => 'Veuillez sélectionner un quartier.',
        ]);

        $draft = $this->ensureDraft();
        $draft['address'] = [
            'town_id' => $validated['town_id'],
            'quarter_id' => $validated['quarter_id'],
        ];
        $this->saveDraft($draft);

        return redirect()->route('seller.register.security');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape 6 : Sécurité (100%)
    |--------------------------------------------------------------------------
    */
    public function showSecurityInfo(): View|RedirectResponse
    {
        if ($redirect = $this->guardUpTo('address')) {
            return $redirect;
        }

        return view('modules.seller.auth.registration.security-info');
    }

    public function storeSecurityInfo(Request $request): RedirectResponse
    {
        if ($redirect = $this->guardUpTo('address')) {
            return $redirect;
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'accept_terms' => ['accepted'],
        ], [
            'password.required' => 'Veuillez créer un mot de passe.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'accept_terms.accepted' => 'Veuillez lire et cocher la case de condition générale de confidentialité.',
        ]);

        $draft = $this->ensureDraft();
        $draft['security'] = [
            'password_encrypted' => Crypt::encryptString($validated['password']),
            'accepted' => true,
        ];
        $draft['dispatched'] = false;
        $this->saveDraft($draft);

        return redirect()->route('seller.register.generating');
    }

    /*
    |--------------------------------------------------------------------------
    | Étape finale : Génération asynchrone de la boutique (StoreGenerationPage)
    |--------------------------------------------------------------------------
    */
    public function showGenerating(): View|RedirectResponse
    {
        if ($redirect = $this->guardUpTo('security')) {
            return $redirect;
        }

        return view('modules.seller.auth.registration.generating');
    }

    public function startGeneration(): JsonResponse
    {
        if ($this->guardUpTo('security') !== null) {
            return response()->json([
                'ok' => false,
                'message' => 'Session d\'inscription incomplète. Veuillez reprendre depuis le début.',
            ], 422);
        }

        $draft = $this->draft();

        // Idempotent : ne relance pas le job si déjà envoyé dans cette session
        if (!empty($draft['dispatched'])) {
            return response()->json(['ok' => true, 'already_dispatched' => true]);
        }

        $personal = $draft['personal'];
        $identity = $draft['identity'];
        $shop = $draft['shop'];
        $type = $draft['type'];
        $address = $draft['address'];

        try {
            $password = Crypt::decryptString($draft['security']['password_encrypted']);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'message' => 'Session de sécurité invalide. Veuillez ressaisir votre mot de passe.',
            ], 422);
        }

        $fields = [
            'firstName' => $personal['firstName'],
            'lastName' => $personal['lastName'],
            'email' => $personal['email'],
            'phone_number' => $personal['phone_number'],
            'birthDate' => $personal['birthDate'],
            'nationality' => $personal['nationality'],
            'shop_name' => $shop['shop_name'],
            'shop_description' => $shop['shop_description'],
            'shop_gender' => $shop['shop_gender'],
            'categories' => $shop['categories'],
            'isWholesaler' => $type['isWholesaler'],
            'product_type' => $type['product_type'],
            'town_id' => $address['town_id'],
            'quarter_id' => $address['quarter_id'],
            'password' => $password,
        ];

        $files = array_filter([
            'identity_card_in_front' => $this->toUploadedFile($identity['identity_card_in_front'] ?? null),
            'identity_card_in_back' => $this->toUploadedFile($identity['identity_card_in_back'] ?? null),
            'identity_card_with_the_person' => $this->toUploadedFile($identity['identity_card_with_the_person'] ?? null),
            'shop_profile' => $this->toUploadedFile($shop['shop_profile'] ?? null),
            'images' => array_values(array_filter(array_map(
                fn (string $p): ?UploadedFile => $this->toUploadedFile($p),
                $shop['images'] ?? [],
            ))),
        ]);

        $response = $this->sellers->createSeller($fields, $files);
        if ($response->failed()) {
            return response()->json([
                'ok' => false,
                'message' => $response->firstError() ?? $response->message ?? 'Une erreur est survenue lors de la création de votre boutique.',
            ], $response->status >= 400 ? $response->status : 500);
        }

        // Nettoyage des fichiers temporaires locaux une fois transmis à l'API
        if (!empty($draft['draft_id'])) {
            Storage::disk('local')->deleteDirectory("seller-onboarding/{$draft['draft_id']}");
        }

        $draft['dispatched'] = true;
        $this->saveDraft($draft);

        return response()->json(['ok' => true]);
    }

    public function checkGenerationStatus(): JsonResponse
    {
        $draft = $this->draft();
        $email = $draft['personal']['email'] ?? null;
        $phone = $draft['personal']['phone_number'] ?? null;
        $encryptedPassword = $draft['security']['password_encrypted'] ?? null;

        if (!$email || !$phone || !$encryptedPassword) {
            return response()->json(['exists' => false, 'expired' => true], 422);
        }

        $response = $this->sellers->checkShopStatus($email);
        $data = is_array($response->data) ? $response->data : [];
        $exists = $response->ok && !empty($data['exists']);

        if (!$exists) {
            return response()->json(['exists' => false]);
        }

        try {
            $password = Crypt::decryptString($encryptedPassword);
            $login = $this->auth->login(Portal::Seller, $phone, $password);
            $redirect = $login->ok ? route('seller.dashboard') : route('seller.login');
        } catch (\Throwable) {
            $redirect = route('seller.login');
        }

        session()->forget(self::SESSION_KEY);

        return response()->json([
            'exists' => true,
            'redirect' => $redirect,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers de brouillon & gardes séquentiels
    |--------------------------------------------------------------------------
    */
    /**
     * @return array<string, mixed>
     */
    private function draft(): array
    {
        $draft = session(self::SESSION_KEY);

        return is_array($draft) ? $draft : [];
    }

    /**
     * @return array<string, mixed>
     */
    private function ensureDraft(): array
    {
        $draft = $this->draft();
        if (empty($draft['draft_id'])) {
            $draft['draft_id'] = (string) Str::uuid();
        }

        return $draft;
    }

    /**
     * @param  array<string, mixed>  $draft
     */
    private function saveDraft(array $draft): void
    {
        session([self::SESSION_KEY => $draft]);
    }

    private function hasPersonal(): bool
    {
        $p = $this->draft()['personal'] ?? [];
        foreach (['firstName', 'lastName', 'email', 'phone_number', 'birthDate', 'nationality'] as $key) {
            if (empty($p[$key])) {
                return false;
            }
        }

        return true;
    }

    private function hasIdentity(): bool
    {
        $i = $this->draft()['identity'] ?? [];
        foreach (['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person'] as $key) {
            if (empty($i[$key]) || !Storage::disk('local')->exists($i[$key])) {
                return false;
            }
        }

        return true;
    }

    private function hasShop(): bool
    {
        $s = $this->draft()['shop'] ?? [];
        if (empty($s['shop_name']) || empty($s['shop_description']) || empty($s['shop_gender']) || empty($s['categories'])) {
            return false;
        }
        if (empty($s['shop_profile']) || !Storage::disk('local')->exists($s['shop_profile'])) {
            return false;
        }
        if (empty($s['images']) || !is_array($s['images'])) {
            return false;
        }

        return true;
    }

    private function hasType(): bool
    {
        $t = $this->draft()['type'] ?? [];

        return array_key_exists('isWholesaler', $t) && $t['isWholesaler'] !== ''
            && array_key_exists('product_type', $t) && $t['product_type'] !== '';
    }

    private function hasAddress(): bool
    {
        $a = $this->draft()['address'] ?? [];

        return !empty($a['town_id']) && !empty($a['quarter_id']);
    }

    private function hasSecurity(): bool
    {
        $s = $this->draft()['security'] ?? [];

        return !empty($s['password_encrypted']) && !empty($s['accepted']);
    }

    private function guardUpTo(string $step): ?RedirectResponse
    {
        if (!$this->hasPersonal()) {
            return redirect()->route('seller.register.personal');
        }
        // Si les fichiers d'identité ont déjà été transmis (dispatched === true), autoriser l'accès à generating
        $dispatched = !empty($this->draft()['dispatched']);
        if (!$dispatched && !$this->hasIdentity()) {
            return redirect()->route('seller.register.identity');
        }
        if (!$dispatched && !$this->hasShop()) {
            return redirect()->route('seller.register.shop');
        }
        if ($step === 'shop') {
            return null;
        }
        if (!$this->hasType()) {
            return redirect()->route('seller.register.type');
        }
        if ($step === 'type') {
            return null;
        }
        if (!$this->hasAddress()) {
            return redirect()->route('seller.register.address');
        }
        if ($step === 'address') {
            return null;
        }
        if (!$this->hasSecurity()) {
            return redirect()->route('seller.register.security');
        }

        return null;
    }

    private function toUploadedFile(?string $relativePath): ?UploadedFile
    {
        if (!$relativePath || !Storage::disk('local')->exists($relativePath)) {
            return null;
        }

        $fullPath = Storage::disk('local')->path($relativePath);
        $mime = Storage::disk('local')->mimeType($relativePath) ?: 'application/octet-stream';

        return new UploadedFile($fullPath, basename($fullPath), $mime, null, true);
    }

    private function cleanPhone(string $phone): string
    {
        return preg_replace('/^\+?237\s*/', '', trim($phone)) ?? trim($phone);
    }
}
