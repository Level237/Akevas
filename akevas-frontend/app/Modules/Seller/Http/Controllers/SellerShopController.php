<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Core\Services\GeoApiService;
use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerShopController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
        private readonly GeoApiService $geo,
        private readonly CatalogApiService $catalog,
    ) {}

    public function reviews(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $shopId = $shop['shop_id'] ?? $shop['id'] ?? null;

        $reviews = $shopId ? $this->sellers->getShopReviews($shopId) : [];

        $ratingsCount = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $sum = 0.0;
        foreach ($reviews as $review) {
            $rating = max(1, min(5, (int) round((float) ($review['rating'] ?? $review['note'] ?? 5))));
            $ratingsCount[$rating]++;
            $sum += $rating;
        }
        $total = count($reviews);
        $avg = $total > 0 ? round($sum / $total, 1) : 0.0;

        return view('modules.seller.shop.reviews', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'reviews' => $reviews,
            'totalReviews' => $total,
            'averageRating' => $avg,
            'ratingsCount' => $ratingsCount,
        ]);
    }

    public function editor(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $towns = $this->geo->getTowns();
        $quarters = $this->geo->getQuarters();
        $genders = $this->catalog->getGenders();
        $categories = $this->sellers->getAllCategories();

        return view('modules.seller.shop.editor', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'towns' => $towns,
            'quarters' => $quarters,
            'genders' => $genders,
            'categories' => $categories,
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:150'],
            'shop_description' => ['nullable', 'string', 'max:2000'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'town_id' => ['nullable', 'string'],
            'quarter_id' => ['nullable', 'string'],
            'street' => ['nullable', 'string', 'max:255'],
            'shop_profile' => ['nullable', 'image', 'max:5120'],
        ]);

        $files = array_filter([
            'shop_profile' => $request->file('shop_profile'),
        ]);

        $response = $this->sellers->updateShop($validated, $files);
        if ($response->failed()) {
            return back()->withErrors(['shop' => $response->firstError() ?? 'Impossible de mettre à jour la boutique.']);
        }

        return redirect()->route('seller.shop.editor')
            ->with('success', 'Informations de la boutique mises à jour.');
    }

    public function updateCategories(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['string'],
        ], [
            'categories.required' => 'Veuillez sélectionner au moins une catégorie.',
        ]);

        $response = $this->sellers->updateCategories([
            'categories' => $validated['categories'],
        ]);

        if ($response->failed()) {
            return back()->withErrors(['categories' => $response->firstError() ?? 'Impossible de mettre à jour les catégories.']);
        }

        return redirect()->route('seller.shop.editor', ['tab' => 'categories'])
            ->with('success', 'Catégories de la boutique mises à jour.');
    }

    public function updateImages(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:5120'],
        ], [
            'images.required' => 'Veuillez sélectionner au moins une image.',
        ]);

        $response = $this->sellers->updateImages([], [
            'images' => $request->file('images'),
        ]);

        if ($response->failed()) {
            return back()->withErrors(['images' => $response->firstError() ?? 'Impossible de mettre à jour les photos.']);
        }

        return redirect()->route('seller.shop.editor', ['tab' => 'images'])
            ->with('success', 'Galerie de la boutique mise à jour.');
    }

    public function editDocs(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];

        return view('modules.seller.shop.docs', [
            'sellerData' => $sellerData,
            'shop' => $shop,
        ]);
    }

    public function updateDocs(Request $request): RedirectResponse
    {
        $request->validate([
            'shop_profile' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_front' => ['nullable', 'image', 'max:5120'],
            'identity_card_in_back' => ['nullable', 'image', 'max:5120'],
            'identity_card_with_the_person' => ['nullable', 'image', 'max:5120'],
        ]);

        $files = array_filter([
            'shop_profile' => $request->file('shop_profile'),
            'identity_card_in_front' => $request->file('identity_card_in_front'),
            'identity_card_in_back' => $request->file('identity_card_in_back'),
            'identity_card_with_the_person' => $request->file('identity_card_with_the_person'),
        ]);

        if (empty($files)) {
            return back()->withErrors(['docs' => 'Veuillez sélectionner au moins un document à envoyer.']);
        }

        $response = $this->sellers->updateDocs([], $files);
        if ($response->failed()) {
            return back()->withErrors(['docs' => $response->firstError() ?? 'Impossible de mettre à jour les documents.']);
        }

        return redirect()->route('seller.dashboard')
            ->with('success', 'Vous avez modifié vos documents avec succès. Notre équipe examine vos données.');
    }

    public function notifications(?string $id = null): View
    {
        $notifications = $this->sellers->getNotifications();
        $selected = null;

        if ($id !== null) {
            $selected = $this->sellers->getNotification($id);
            if ($selected === null) {
                foreach ($notifications as $notif) {
                    if ((string) ($notif['id'] ?? '') === $id) {
                        $selected = $notif;
                        break;
                    }
                }
            }
        } elseif (!empty($notifications)) {
            $selected = $notifications[0];
        }

        return view('modules.seller.shop.notifications', [
            'notifications' => $notifications,
            'selected' => $selected,
        ]);
    }

    public function account(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];

        return view('modules.seller.shop.account', [
            'sellerData' => $sellerData,
            'shop' => $shop,
        ]);
    }

    public function catalogue(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $products = $this->sellers->getProducts();

        return view('modules.seller.shop.catalogue', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'products' => $products,
        ]);
    }
}
