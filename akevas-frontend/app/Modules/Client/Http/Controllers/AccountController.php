<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Core\Services\CatalogApiService;
use App\Core\Services\CustomerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private readonly CustomerApiService $customer,
        private readonly CatalogApiService $catalog,
        private readonly PortalSessionManager $sessions,
    ) {}

    public function index(): View
    {
        $orders = $this->customer->listOrders();

        return view('modules.client.account.index', [
            'user' => $this->customer->currentUser() ?? $this->sessions->user(Portal::Client) ?? [],
            'recentOrders' => array_slice($orders, 0, 5),
            'ordersCount' => count($orders),
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function orders(): View
    {
        return view('modules.client.account.orders', [
            'orders' => $this->customer->listOrders(),
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function showOrder(string $id): View
    {
        $order = $this->customer->showOrder($id);
        if (!$order) {
            abort(404, 'Commande introuvable.');
        }

        return view('modules.client.account.order-detail', [
            'order' => $order,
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

        $response = $this->customer->updateProfile($validated);

        if ($response->failed()) {
            return back()->withInput()->withErrors([
                'email' => $response->firstError() ?? 'Impossible de mettre à jour le profil.',
            ]);
        }

        return back()->with('success', 'Votre profil a été mis à jour.');
    }
}
