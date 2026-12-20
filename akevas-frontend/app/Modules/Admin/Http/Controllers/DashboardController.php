<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    public function index(): View
    {
        $bundle = $this->admin->getDashboardBundle();

        return view('modules.admin.dashboard', [
            'activeStats' => $bundle['activeStats'],
            'sellerStats' => $bundle['sellerStats'],
            'deliveryStats' => $bundle['deliveryStats'],
            'recentSellers' => $bundle['recentSellers'],
            'recentDeliveries' => $bundle['recentDeliveries'],
            'recentProducts' => $bundle['recentProducts'],
            'recentOrders' => array_map([AdminOrderController::class, 'normalizePaymentOrder'], $bundle['recentOrders']),
        ]);
    }
}
