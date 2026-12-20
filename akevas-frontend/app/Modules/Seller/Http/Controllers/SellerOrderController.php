<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerOrderController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
    ) {}

    public function index(Request $request): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $shop = is_array($sellerData['shop'] ?? null) ? $sellerData['shop'] : [];
        $isSeller = (int) ($sellerData['isSeller'] ?? 0);
        $storeState = (string) ($shop['state'] ?? '0');
        $isSellerValidated = !empty($sellerData)
            && $isSeller === 1
            && (!array_key_exists('state', $shop) || (string) $shop['state'] === '1');
        $statusFilter = trim((string) $request->query('status', 'all'));

        $orders = $isSellerValidated ? $this->sellers->getOrders() : [];

        $counts = [
            'all' => count($orders),
            'pending' => count(array_filter($orders, fn (array $o): bool => (string) ($o['status'] ?? '0') === '0')),
            'delivering' => count(array_filter($orders, fn (array $o): bool => (string) ($o['status'] ?? '') === '1')),
            'delivered' => count(array_filter($orders, fn (array $o): bool => (string) ($o['status'] ?? '') === '2')),
            'cancelled' => count(array_filter($orders, fn (array $o): bool => (string) ($o['status'] ?? '') === '3')),
        ];

        if ($statusFilter !== 'all') {
            $orders = array_values(array_filter($orders, fn (array $o): bool => (string) ($o['status'] ?? '0') === $statusFilter));
        }

        return view('modules.seller.orders.index', [
            'sellerData' => $sellerData,
            'shop' => $shop,
            'coins' => (int) ($shop['coins'] ?? 0),
            'isSeller' => $isSeller,
            'isSellerValidated' => $isSellerValidated,
            'storeState' => $storeState,
            'orders' => $orders,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function show(string $id): View|RedirectResponse
    {
        $order = $this->sellers->showOrder($id);
        if ($order === null) {
            return redirect()->route('seller.orders.index')
                ->withErrors(['order' => 'Commande introuvable.']);
        }

        return view('modules.seller.orders.show', [
            'order' => $order,
        ]);
    }
}
