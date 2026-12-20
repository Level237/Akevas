<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Core\Services\CartSessionService;
use App\Core\Services\CatalogApiService;
use App\Core\Services\CustomerApiService;
use App\Core\Services\PaymentApiService;
use App\Core\Support\OrderNormalizer;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private readonly CustomerApiService $customer,
        private readonly CatalogApiService $catalog,
        private readonly CartSessionService $cart,
        private readonly PaymentApiService $payments,
        private readonly PortalSessionManager $sessions,
    ) {}

    public function index(): View
    {
        $user = $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [];
        $orders = OrderNormalizer::normalizeList($this->customer->listOrders());
        $apiStats = $this->customer->stats();

        $computedTotalSpent = array_reduce(
            $orders,
            fn (float $carry, array $order): float => $carry + (float) ($order['total'] ?? 0),
            0.0,
        );
        $computedInProgress = count(array_filter(
            $orders,
            fn (array $order): bool => in_array((string) ($order['status'] ?? ''), ['0', '1'], true),
        ));

        $stats = [
            'total_orders' => (int) ($apiStats['total_orders'] ?? count($orders)),
            'total_amount' => (float) ($apiStats['total_amount'] ?? $computedTotalSpent),
            'orders_in_progress' => (int) ($apiStats['orders_in_progress'] ?? $computedInProgress),
            'cart_count' => $this->cart->totalQuantity(),
        ];

        return view('modules.client.account.index', [
            'user' => $user,
            'stats' => $stats,
            'recentOrders' => array_slice($orders, 0, 5),
            'ordersCount' => $stats['total_orders'],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function orders(): View
    {
        $user = $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [];
        $orders = OrderNormalizer::normalizeList($this->customer->listOrders());

        return view('modules.client.account.orders', [
            'user' => $user,
            'orders' => $orders,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function showOrder(string $id): View
    {
        $rawOrder = $this->customer->showOrder($id);
        if (!$rawOrder) {
            abort(404, 'Commande introuvable.');
        }

        $user = $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [];

        return view('modules.client.account.order-detail', [
            'user' => $user,
            'order' => OrderNormalizer::normalize($rawOrder),
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function showReceipt(string $ref): View
    {
        $payment = $this->payments->showPaymentByReference($ref);
        if (!$payment) {
            abort(404, 'Reçu de paiement introuvable.');
        }

        $rawOrders = [];
        if (isset($payment['order']) && is_array($payment['order'])) {
            $rawOrders = array_is_list($payment['order']) ? $payment['order'] : [$payment['order']];
        }

        $orders = OrderNormalizer::normalizeList($rawOrders);
        $mainOrder = $orders[0] ?? [];

        $allItems = [];
        $itemsSubtotal = 0.0;
        foreach ($orders as $ord) {
            foreach ($ord['items'] ?? [] as $item) {
                $allItems[] = $item;
                $itemsSubtotal += (float) ($item['total'] ?? 0);
            }
        }

        $shippingFee = (float) ($mainOrder['shipping_fee'] ?? 0);
        $taxAmount = round($itemsSubtotal * 0.03);
        $totalAmount = (float) ($payment['price'] ?? ($itemsSubtotal + $shippingFee + $taxAmount));

        // Génération déterministe des barres du code-barres à partir du hash MD5 de la référence
        $hash = md5($ref);
        $bars = [];
        for ($i = 0; $i < 32; $i++) {
            $bars[] = hexdec($hash[$i]) >= 8 ? 3 : 1.5;
        }

        return view('modules.client.account.receipt', [
            'user' => $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [],
            'payment' => $payment,
            'ref' => (string) ($payment['transaction_ref'] ?? $ref),
            'orders' => $orders,
            'mainOrder' => $mainOrder,
            'allItems' => $allItems,
            'itemsSubtotal' => $itemsSubtotal,
            'shippingFee' => $shippingFee,
            'taxAmount' => $taxAmount,
            'totalAmount' => $totalAmount,
            'bars' => $bars,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function profile(): View
    {
        return view('modules.client.account.profile', [
            'user' => $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'userName' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone_number' => ['required', 'string', 'max:30'],
        ]);

        $cleanPhone = preg_replace('/^\+?237\s*/', '', trim($validated['phone_number'])) ?? trim($validated['phone_number']);

        $response = $this->customer->updateProfile([
            'userName' => $validated['userName'],
            'email' => $validated['email'],
            'phone_number' => $cleanPhone,
        ]);

        if ($response->failed()) {
            return back()->withInput()->withErrors([
                'email' => $response->firstError() ?? 'Impossible de mettre à jour le profil.',
            ]);
        }

        $this->sessions->updateUser(Portal::Client, [
            'userName' => $validated['userName'],
            'name' => $validated['userName'],
            'email' => $validated['email'],
            'phone_number' => $cleanPhone,
        ]);

        return back()->with('success', 'Votre profil a été mis à jour.');
    }
}
