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
        $isSeller = (int) ($sellerData['isSeller'] ?? 0);
        $rejectedCount = (int) ($sellerData['last_feedbacks_product_verification'] ?? 0);
        $unreadNotificationsCount = (int) ($sellerData['notifications_is_count'] ?? 0);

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
                'description' => 'Votre boutique a été validée. Vous pouvez commencer à vendre',
                'text_color' => 'text-emerald-600',
                'bg' => 'bg-emerald-50 border-emerald-200',
                'estimate' => null,
            ],
            '2' => [
                'title' => 'Validation refusée',
                'description' => "Votre demande n'a pas été approuvée. Consultez les détails ci-dessous",
                'text_color' => 'text-rose-600',
                'bg' => 'bg-rose-50 border-rose-200',
                'estimate' => null,
            ],
            default => [
                'title' => 'En attente de validation',
                'description' => "Votre demande est en cours d'examen par notre équipe",
                'text_color' => 'text-amber-600',
                'bg' => 'bg-amber-50 border-amber-200',
                'estimate' => '24-48 heures',
            ],
        };

        $feedbacks = [];
        if (isset($sellerData['feedbacks']) && is_array($sellerData['feedbacks'])) {
            $feedbacks = array_values(array_filter($sellerData['feedbacks'], 'is_array'));
        } elseif (!empty($sellerData['feedback'])) {
            $fb = $sellerData['feedback'];
            $feedbacks = [is_array($fb) ? $fb : ['id' => 1, 'message' => (string) $fb]];
        } elseif (!empty($sellerData['last_feedback'])) {
            $fb = $sellerData['last_feedback'];
            $feedbacks = [is_array($fb) ? $fb : ['id' => 1, 'message' => (string) $fb]];
        } elseif (!empty($shop['feedback'])) {
            $fb = $shop['feedback'];
            $feedbacks = [is_array($fb) ? $fb : ['id' => 1, 'message' => (string) $fb]];
        }

        $stats = [
            'visits' => (int) ($shop['visitTotal'] ?? $shop['views'] ?? $sellerData['views'] ?? 0),
            'products_count' => (int) ($shop['products_count'] ?? $sellerData['products_count'] ?? $sellerData['total_products'] ?? 0),
            'orders_count' => (int) ($shop['orders_count'] ?? $sellerData['orders_count'] ?? $sellerData['total_orders'] ?? 0),
            'revenue' => (float) ($shop['total_earnings'] ?? $sellerData['total_revenue'] ?? $sellerData['revenue'] ?? ($shop['balance'] ?? 0)),
            'coins' => $coins,
        ];

        $completedSteps = match (true) {
            $shopLevel >= 4 => 3,
            $shopLevel === 3 => 2,
            $shopLevel === 2 => 1,
            default => 0,
        };

        return view('modules.seller.dashboard', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'storeState' => $storeState,
            'shopLevel' => $shopLevel,
            'coins' => $coins,
            'isSeller' => $isSeller,
            'isSellerValidated' => !empty($sellerData) && $isSeller === 1 && $storeState === '1',
            'rejectedCount' => $rejectedCount,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'galleryEmpty' => $galleryEmpty,
            'statusMeta' => $statusMeta,
            'stats' => $stats,
            'feedbacks' => $feedbacks,
            'completedSteps' => $completedSteps,
        ]);
    }
}
