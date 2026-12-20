<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
    ) {}

    public function index(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $storeState = (string) ($shop['state'] ?? '0');
        $shopLevel = (int) ($shop['level'] ?? 0);
        $coins = (int) ($shop['coins'] ?? 0);
        $isSeller = (int) ($sellerData['isSeller'] ?? 1);
        $rejectedCount = (int) ($sellerData['last_feedbacks_product_verification'] ?? 0);

        $shopImages = is_array($shop['images'] ?? null) ? $shop['images'] : [];
        $galleryEmpty = count(array_filter($shopImages, function ($img): bool {
            if (is_string($img)) {
                return trim($img) !== '';
            }
            if (is_array($img)) {
                return !empty($img['path']) || !empty($img['url']);
            }

            return false;
        })) === 0;

        $statusMeta = match ($storeState) {
            '1' => [
                'title' => 'Boutique approuvée',
                'description' => 'Votre boutique est validée et visible sur Akevas. Vous pouvez vendre vos produits.',
                'bg' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'icon_bg' => 'bg-emerald-100 text-emerald-700',
                'estimate' => null,
            ],
            '2' => [
                'title' => 'Validation refusée',
                'description' => 'Votre demande n\'a pas été approuvée. Consultez le motif ci-dessous et mettez à jour vos documents.',
                'bg' => 'bg-rose-50 border-rose-200 text-rose-800',
                'icon_bg' => 'bg-rose-100 text-rose-700',
                'estimate' => null,
            ],
            default => [
                'title' => 'En attente de validation',
                'description' => 'Votre demande est en cours d\'examen par notre équipe.',
                'bg' => 'bg-amber-50 border-amber-200 text-amber-800',
                'icon_bg' => 'bg-amber-100 text-amber-700',
                'estimate' => '24 à 48 heures',
            ],
        };

        $recentOrders = [];
        $notifications = [];
        if ($isSeller !== 0) {
            $recentOrders = array_slice($this->sellers->getOrders(), 0, 5);
            $notifications = array_slice($this->sellers->getRecentNotifications(), 0, 5);
        }

        $stats = [
            'products_count' => (int) ($sellerData['products_count'] ?? $sellerData['total_products'] ?? ($shop['products_count'] ?? 0)),
            'orders_count' => (int) ($sellerData['orders_count'] ?? $sellerData['total_orders'] ?? count($recentOrders)),
            'revenue' => (float) ($sellerData['total_revenue'] ?? $sellerData['revenue'] ?? ($shop['balance'] ?? 0)),
            'views' => (int) ($shop['views'] ?? $sellerData['views'] ?? 0),
            'coins' => $coins,
        ];

        $feedback = $sellerData['feedback'] ?? $sellerData['last_feedback'] ?? ($shop['feedback'] ?? null);

        return view('modules.seller.dashboard', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'storeState' => $storeState,
            'shopLevel' => $shopLevel,
            'coins' => $coins,
            'isSeller' => $isSeller,
            'rejectedCount' => $rejectedCount,
            'galleryEmpty' => $galleryEmpty,
            'statusMeta' => $statusMeta,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'notifications' => $notifications,
            'feedback' => $feedback,
        ]);
    }
}
