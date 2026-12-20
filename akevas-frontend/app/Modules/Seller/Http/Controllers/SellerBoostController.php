<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerBoostController extends Controller
{
    /** @var list<array{id: string, duration: int, label: string, price: int, description: string, popular?: bool, features: list<string>}> */
    public const PRODUCT_BOOST_OPTIONS = [
        [
            'id' => 'boost_24h',
            'duration' => 1,
            'label' => 'Flash 24h',
            'price' => 500,
            'description' => 'Pic de visibilité immédiat',
            'features' => ['Top des recherches', 'Badge « Flash »', 'Visibilité x5'],
        ],
        [
            'id' => 'boost_3d',
            'duration' => 3,
            'label' => 'Populaire 3 Jours',
            'price' => 1200,
            'description' => 'Idéal pour le week-end',
            'popular' => true,
            'features' => ['Top des recherches', 'Badge « Hot »', 'Visibilité x10', 'Recommandé'],
        ],
        [
            'id' => 'boost_7d',
            'duration' => 7,
            'label' => 'Vedette 7 Jours',
            'price' => 2500,
            'description' => 'Exposition maximale toute la semaine',
            'features' => ['Top des recherches', 'Badge « Star »', 'Visibilité x20', 'Support prioritaire'],
        ],
    ];

    public function __construct(
        private readonly SellerApiService $sellers,
        private readonly CatalogApiService $catalog,
    ) {}

    public function recharge(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];

        return view('modules.seller.boost.recharge', [
            'sellerData' => $sellerData,
            'coins' => (int) ($sellerData['shop']['coins'] ?? 0),
        ]);
    }

    public function coinTicket(string $ref): View
    {
        $ticket = $this->sellers->getTicketCoin($ref);
        $sellerData = $this->sellers->currentSeller() ?? [];

        return view('modules.seller.boost.ticket', [
            'ref' => $ref,
            'ticket' => $ticket,
            'shop' => is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [],
        ]);
    }

    public function storeBoost(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $subscriptions = $this->sellers->getSubscriptions();

        return view('modules.seller.boost.store', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'shopLevel' => (int) ($shop['level'] ?? 0),
            'subscriptions' => $subscriptions,
        ]);
    }

    public function submitStoreBoost(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subscription_id' => ['required', 'string'],
            'coins' => ['required', 'numeric', 'min:1'],
        ]);

        $response = $this->sellers->boostShop([
            'subscription_id' => $validated['subscription_id'],
            'coins' => (int) $validated['coins'],
        ]);

        if ($response->failed()) {
            return back()->withErrors(['boost' => $response->firstError() ?? 'Le boost de la boutique a échoué.']);
        }

        $paymentId = is_array($response->data) ? ($response->data['paymentId'] ?? $response->data['reference'] ?? null) : null;

        return redirect()->route('seller.pro')
            ->with('success', 'Votre boutique a été boostée avec succès !'.($paymentId ? " Référence : {$paymentId}" : ''));
    }

    public function productBoost(string $productUrl): View|RedirectResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $product = $this->catalog->getProductDetail($productUrl);

        if ($product === null) {
            return redirect()->route('seller.products.index')
                ->withErrors(['boost' => 'Produit introuvable pour le boost.']);
        }

        return view('modules.seller.boost.product', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'product' => $product,
            'options' => self::PRODUCT_BOOST_OPTIONS,
        ]);
    }

    public function submitProductBoost(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'string'],
            'boost_type' => ['required', 'in:boost_24h,boost_3d,boost_7d'],
        ]);

        $option = collect(self::PRODUCT_BOOST_OPTIONS)->firstWhere('id', $validated['boost_type']);
        if (!$option) {
            return back()->withErrors(['boost' => 'Formule de boost invalide.']);
        }

        $response = $this->sellers->boostProduct([
            'product_id' => $validated['product_id'],
            'boost_type' => $option['id'],
            'duration' => $option['duration'],
            'coins' => $option['price'],
        ]);

        if ($response->failed()) {
            return back()->withErrors(['boost' => $response->firstError() ?? 'Le boost du produit a échoué.']);
        }

        $paymentId = is_array($response->data) ? ($response->data['paymentId'] ?? $response->data['reference'] ?? null) : null;

        return redirect()->route('seller.products.index')
            ->with('success', "Boost « {$option['label']} » activé avec succès !".($paymentId ? " Référence : {$paymentId}" : ''));
    }
}
