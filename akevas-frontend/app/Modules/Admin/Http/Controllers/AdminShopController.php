<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Core\Services\GeoApiService;
use App\Core\Support\ProductNormalizer;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminShopController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
        private readonly GeoApiService $geo,
    ) {}

    public function index(): View|RedirectResponse
    {
        $response = $this->admin->getSellersResponse();

        if ($response->status === 401) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
        }

        if ($response->failed()) {
            Log::warning('AdminShopController::index failed', [
                'status' => $response->status,
                'message' => $response->message,
            ]);

            return view('modules.admin.shops.index', [
                'shops' => [],
                'apiError' => $response->message ?? "Impossible de charger la liste des boutiques (erreur HTTP {$response->status}).",
            ]);
        }

        $rawSellers = $this->admin->parseSellers($response);
        $shops = array_map(fn (array $seller): array => $this->normalizeSellerForList($seller), $rawSellers);

        return view('modules.admin.shops.index', [
            'shops' => $shops,
            'apiError' => null,
        ]);
    }

    public function create(): View
    {
        $locations = $this->geo->getLocations();
        $categories = $this->admin->getAllCategories();

        return view('modules.admin.shops.create', [
            'towns' => $locations['towns'],
            'quarters' => $locations['quarters'],
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:150'],
            'lastName' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone_number' => ['required', 'string', 'max:30'],
            'birthDate' => ['required', 'date'],
            'nationality' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
            'isWholesaler' => ['nullable'],
            'shop_name' => ['required', 'string', 'max:180'],
            'shop_description' => ['nullable', 'string', 'max:2000'],
            'town_id' => ['required', 'string'],
            'quarter_id' => ['required', 'string'],
            'product_type' => ['required', 'string', 'max:100'],
            'shop_gender' => ['required', 'string', 'max:40'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string'],
            'shop_profile' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_front' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_back' => ['nullable', 'image', 'max:5120'],
            'identity_card_with_the_person' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $fields = [
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'birthDate' => $validated['birthDate'],
            'nationality' => $validated['nationality'],
            'password' => $validated['password'],
            'isWholesaler' => $request->boolean('isWholesaler') ? '1' : '0',
            'shop_name' => $validated['shop_name'],
            'shop_description' => $validated['shop_description'] ?? '',
            'town_id' => $validated['town_id'],
            'quarter_id' => $validated['quarter_id'],
            'product_type' => $validated['product_type'],
            'shop_gender' => $validated['shop_gender'],
            'categories' => $validated['categories'] ?? [],
        ];

        $files = array_filter([
            'shop_profile' => $request->file('shop_profile'),
            'identity_card_in_front' => $request->file('identity_card_in_front'),
            'identity_card_in_back' => $request->file('identity_card_in_back'),
            'identity_card_with_the_person' => $request->file('identity_card_with_the_person'),
            'images' => $request->file('images'),
        ]);

        $response = $this->admin->addShop($fields, $files);
        if ($response->status === 401) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
        }

        if ($response->failed()) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['shop' => $response->firstError() ?? $response->message ?? 'Erreur lors de la création de la boutique.']);
        }

        return redirect()->route('admin.shops.index')
            ->with('success', 'Boutique créée avec succès.');
    }

    public function show(string $id): View|RedirectResponse
    {
        $response = $this->admin->getSellerResponse($id);

        if ($response->status === 401) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
        }

        if ($response->failed()) {
            Log::warning('AdminShopController::show failed', [
                'shop_id' => $id,
                'status' => $response->status,
                'message' => $response->message,
            ]);

            $error = $response->status === 404
                ? 'Boutique introuvable.'
                : ($response->message ?? "Impossible de charger les détails de la boutique (erreur HTTP {$response->status}).");

            return redirect()->route('admin.shops.index')
                ->withErrors(['shop' => $error]);
        }

        $seller = $this->admin->parseSeller($response);
        if ($seller === null || $seller === []) {
            return redirect()->route('admin.shops.index')
                ->withErrors(['shop' => 'Boutique introuvable.']);
        }

        $shop = is_array($seller['shop'] ?? null) ? $seller['shop'] : [];
        $shopId = (string) ($shop['shop_id'] ?? $shop['id'] ?? $id);
        $state = $this->normalizeShopState($shop['state'] ?? null);
        $shopProfile = ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null);
        $shopCover = ProductNormalizer::validImageUrl($shop['cover'] ?? null);

        $gallery = [];
        if (is_array($shop['images'] ?? null)) {
            foreach ($shop['images'] as $img) {
                $candidate = is_array($img) ? ($img['path'] ?? $img['url'] ?? null) : $img;
                $valid = ProductNormalizer::validImageUrl($candidate);
                if ($valid !== null) {
                    $gallery[] = $valid;
                }
            }
        }

        $kycFields = [
            'identity_card_in_front' => 'CNI Recto',
            'identity_card_in_back' => 'CNI Verso',
            'identity_card_with_the_person' => 'Photo avec CNI',
        ];
        $sellerId = $seller['id'] ?? null;
        $hasNumericSellerId = is_numeric($sellerId) && (int) $sellerId > 0;
        $kycDocs = [];
        foreach ($kycFields as $field => $label) {
            $url = ProductNormalizer::validImageUrl($seller[$field] ?? null);
            if ($url !== null) {
                $kycDocs[] = [
                    'field' => $field,
                    'label' => $label,
                    'url' => $url,
                    'proxy_url' => $hasNumericSellerId
                        ? route('admin.kyc.document', ['userId' => (int) $sellerId, 'field' => $field])
                        : null,
                ];
            }
        }

        $shopProducts = is_array($shop['products'] ?? null)
            ? ProductNormalizer::normalizeList(array_values(array_filter($shop['products'], 'is_array')))
            : [];

        $feedbacks = is_array($seller['feedbacks'] ?? null)
            ? array_values(array_filter($seller['feedbacks'], 'is_array'))
            : [];

        return view('modules.admin.shops.show', [
            'seller' => $seller,
            'shop' => $shop,
            'shopId' => $shopId,
            'state' => $state,
            'shopProfile' => $shopProfile,
            'shopCover' => $shopCover,
            'gallery' => $gallery,
            'kycDocs' => $kycDocs,
            'shopProducts' => $shopProducts,
            'feedbacks' => $feedbacks,
        ]);
    }

    public function confirm(Request $request, string $id): RedirectResponse
    {
        $action = (string) $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'message' => ['required', 'string', 'max:1000'],
                'user_id' => ['nullable', 'integer'],
            ], [
                'message.required' => 'Veuillez saisir le motif du rejet.',
            ]);

            $userId = $validated['user_id'] ?? null;
            if ($userId === null) {
                $seller = $this->admin->getSeller($id);
                $userId = $seller['id'] ?? null;
            }

            if ($userId === null || !is_numeric($userId)) {
                return back()->withErrors(['shop' => 'Impossible d\'identifier le propriétaire de la boutique.']);
            }

            $payload = [
                'state' => '2',
                'isPublished' => 0,
                'isSeller' => false,
                'shop_level' => '1',
                'user_id' => (int) $userId,
                'message' => $validated['message'],
            ];

            $response = $this->admin->confirmOrNotShop($id, $payload);
            if ($response->status === 401) {
                return redirect()->route('admin.login')
                    ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
            }

            if ($response->failed()) {
                return back()->withErrors(['shop' => $response->firstError() ?? $response->message ?? 'Impossible de rejeter cette boutique.']);
            }

            return redirect()->route('admin.shops.index')
                ->with('success', 'Boutique rejetée avec succès.');
        }

        $payload = [
            'state' => '1',
            'isPublished' => 1,
            'shop_level' => '2',
            'isSeller' => true,
        ];

        $response = $this->admin->confirmOrNotShop($id, $payload);
        if ($response->status === 401) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
        }

        if ($response->failed()) {
            return back()->withErrors(['shop' => $response->firstError() ?? $response->message ?? 'Impossible d\'approuver cette boutique.']);
        }

        return redirect()->route('admin.shops.index')
            ->with('success', 'Boutique approuvée avec succès.');
    }

    public function giveCoins(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_id' => ['required', 'string', 'max:64'],
            'coins' => ['required', 'integer', 'min:1', 'max:1000000'],
            'return_to' => ['nullable', 'in:index,show'],
        ], [
            'coins.min' => 'Le nombre de coins doit être supérieur à 0.',
            'coins.max' => 'Le nombre de coins ne peut pas dépasser 1 000 000.',
        ]);

        $shopId = (string) $validated['shop_id'];
        $coins = (int) $validated['coins'];
        $response = $this->admin->sendCoinsToShop($shopId, $coins);

        if ($response->status === 401) {
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Votre session administrateur a expiré. Veuillez vous reconnecter.']);
        }

        if ($response->failed()) {
            return back()->withErrors(['coins' => $response->firstError() ?? $response->message ?? 'Erreur lors de l\'ajout des coins.']);
        }

        $redirect = ($validated['return_to'] ?? 'index') === 'show'
            ? redirect()->route('admin.shops.show', $shopId)
            : redirect()->route('admin.shops.index');

        return $redirect->with('success', $coins.' coins ajoutés avec succès.');
    }

    public function kycDocument(int $userId, string $field): Response
    {
        $res = $this->admin->getKycDocument($userId, $field);
        if ($res === null) {
            abort(404);
        }

        return response($res->body(), 200, [
            'Content-Type' => $res->header('Content-Type') ?: 'image/jpeg',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * @param  array<string, mixed>  $seller
     * @return array<string, mixed>
     */
    private function normalizeSellerForList(array $seller): array
    {
        $shop = is_array($seller['shop'] ?? null) ? $seller['shop'] : [];
        $shopId = (string) ($shop['shop_id'] ?? $shop['id'] ?? '');

        return [
            'id' => (string) ($seller['id'] ?? ''),
            'firstName' => (string) ($seller['firstName'] ?? ''),
            'lastName' => (string) ($seller['lastName'] ?? ''),
            'email' => (string) ($seller['email'] ?? ''),
            'phone_number' => (string) ($seller['phone_number'] ?? ''),
            'created_at' => (string) ($seller['created_at'] ?? ''),
            'shop_id' => $shopId,
            'has_shop' => $shopId !== '',
            'shop_name' => (string) ($shop['shop_name'] ?? 'Boutique sans nom'),
            'shop_key' => (string) ($shop['shop_key'] ?? ''),
            'shop_profile' => ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null) ?? '',
            'town' => (string) ($shop['town'] ?? ''),
            'quarter' => (string) ($shop['quarter'] ?? ''),
            'state' => $this->normalizeShopState($shop['state'] ?? null),
            'products_count' => (int) ($shop['products_count'] ?? 0),
            'coins' => (int) ($shop['coins'] ?? 0),
        ];
    }

    private function normalizeShopState(mixed $raw): string
    {
        if ($raw === '1' || $raw === 1) {
            return '1';
        }

        if ($raw === '2' || $raw === 2) {
            return '2';
        }

        return '0';
    }
}
