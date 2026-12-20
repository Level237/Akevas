<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Core\Services\GeoApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminShopController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
        private readonly GeoApiService $geo,
    ) {}

    public function index(): View
    {
        $shops = $this->admin->getSellers();

        return view('modules.admin.shops.index', [
            'shops' => $shops,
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
        $seller = $this->admin->getSeller($id);
        if ($seller === null) {
            return redirect()->route('admin.shops.index')
                ->withErrors(['shop' => 'Boutique introuvable.']);
        }

        return view('modules.admin.shops.show', [
            'seller' => $seller,
            'shop' => is_array($seller['shop'] ?? null) ? $seller['shop'] : [],
        ]);
    }

    public function confirm(Request $request, string $id): RedirectResponse
    {
        $action = (string) $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'message' => ['required', 'string', 'max:1000'],
                'user_id' => ['nullable'],
            ], [
                'message.required' => 'Veuillez saisir le motif du rejet.',
            ]);

            $payload = [
                'state' => '2',
                'isPublished' => 0,
                'isSeller' => false,
                'shop_level' => '1',
                'user_id' => $validated['user_id'] ?? null,
                'message' => $validated['message'],
            ];

            $response = $this->admin->confirmOrNotShop($id, $payload);
            if ($response->failed()) {
                return back()->withErrors(['shop' => $response->firstError() ?? 'Impossible de rejeter cette boutique.']);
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
        if ($response->failed()) {
            return back()->withErrors(['shop' => $response->firstError() ?? 'Impossible d\'approuver cette boutique.']);
        }

        return redirect()->route('admin.shops.index')
            ->with('success', 'Boutique approuvée avec succès.');
    }

    public function giveCoins(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_id' => ['required', 'string'],
            'coins' => ['required', 'integer', 'min:1'],
        ], [
            'coins.min' => 'Le nombre de coins doit être supérieur à 0.',
        ]);

        $response = $this->admin->sendCoinsToShop($validated['shop_id'], (int) $validated['coins']);
        if ($response->failed()) {
            return back()->withErrors(['coins' => $response->firstError() ?? 'Erreur lors de l\'ajout des coins.']);
        }

        return redirect()->route('admin.shops.index')
            ->with('success', $validated['coins'].' coins ajoutés avec succès.');
    }
}
